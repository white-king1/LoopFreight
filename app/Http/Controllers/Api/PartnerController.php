<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Partner;
use Illuminate\Http\Request;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\Enums\DriverStatusEnums;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\DTOs\Partner\PartnerIndexDTO;
use App\Mail\PartnerApplicationStatus;
use App\DTOs\Partner\AddFleetMemberDTO;
use App\Mail\DriverApplicationDecision;
use App\Mail\DriverApplicationReceived;
use Illuminate\Support\Facades\Storage;
use App\DTOs\Partner\AppliedPartnersDTO;
use App\Mail\PartnerApplicationReceived;
use App\DTOs\Partner\ApprovedPartnersDTO;
use App\Mail\FleetApplicationUnderReview;
use App\DTOs\Partner\PartnerApplicationDTO;
use App\Enums\DriverApplicationStatusEnums;
use App\Enums\PartnerApplicationStatusEnums;
use Illuminate\Support\Facades\Notification;
use App\Actions\Partner\AddFleetMemberAction;
use App\Actions\Partner\GetPartnerListAction;
use App\Events\Partner\PartnerEarningsViewed;
use App\DTOs\Partner\ViewPartnerDeliveriesDTO;
use Illuminate\Validation\ValidationException;
use App\Events\Partner\PartnerListFetchedEvent;
use App\Actions\Partner\GetPartnerDriversAction;
use App\Actions\Partner\GetPartnerEarningsAction;
use App\Actions\Partner\PartnerApplicationAction;
use App\DTOs\Partner\ReviewPartnerApplicationDTO;
use App\DTOs\Driver\AdminApproveOrRejectDriverDTO;
use App\Actions\Partner\FetchAppliedPartnersAction;
use App\Actions\Partner\FetchApprovedPartnersAction;
use App\Actions\Partner\ViewPartnerDeliveriesAction;
use App\Actions\Partner\FleetApplicationDecisionAction;
use App\Actions\Partner\GetPartnerTransportModesAction;
use App\Actions\Partner\ReviewPartnerApplicationAction;
use App\Events\Partner\PartnerApplicationReviewedEvent;
use App\Notifications\Admin\NewFleetApplicationNotification;
use App\Notifications\Admin\NewDriverApplicationNotification;
use App\Notifications\Admin\NewPartnerApplicationNotification;
use App\Notifications\User\DriverApplicationDecisionNotification;


class PartnerController extends Controller
{
    public function partnerApplicationForm(
        Request $request,
        PartnerApplicationAction $action,
        TextNgService $textNg,
        TwilioService $twilio
    ) {
        $user = Auth::user();

        if (! $user) {
            return failureResponse('Unauthorized. Please login to continue.', 403);
        }

        $request->validate([
            'driver_info.license_image'           => 'required|file',
            'driver_info.national_id_image'       => 'required|file',
            'driver_info.profile_photo'           => 'required|file',
            'transport_info.image'                => 'required|file',
            'transport_info.registration_document' => 'required|file',
        ]);

        $partner = $user->partner;

        if ($partner && $partner->application_status === PartnerApplicationStatusEnums::REVIEW) {
            return failureResponse('You already have an ongoing application under review.', 422);
        }

        $dto = new PartnerApplicationDTO(
            $user,
            array_merge(
                $request->input('partner_info', []),
                $request->file('partner_info', [])
            ),
            array_merge(
                $request->input('transport_info', []),
                $request->file('transport_info', [])
            ),
            array_merge(
                $request->input('driver_info', []),
                $request->file('driver_info', [])
            )
        );


        $result = $action->execute($dto, $user);
        $driver = $result['driver'];
        $transport = $result['transport'];
        $partner = $result['partner'];

        /** @var \App\Models\User $user */
        $user = Auth::user();

        //In-app Notification for user as a partner
        $user->notify(new \App\Notifications\User\PartnerApplicationReceivedNotification($user->name));

        //In-app Notification for user as a driver
        $user->notify(new \App\Notifications\User\DriverApplicationReceivedNotification($driver->name));

        //Notify partner by email
        if ($user->email) {
            try {
                Mail::to($user->email)->send(new PartnerApplicationReceived($partner));
            } catch (\Throwable $e) {
                logError("Partner email failed", $e);
            }
        }

        //Notify driver by email
        if ($driver->email) {
            try {
                Mail::to($driver->email)->send(new DriverApplicationReceived($driver));
            } catch (\Throwable $e) {
                logError("Driver email failed", $e);
            }
        }

        $admins = User::role('admin')->get();
        Notification::send($admins, new NewPartnerApplicationNotification($partner));
        Notification::send($admins, new NewDriverApplicationNotification($driver));

        //SMS and WhatsApp messages
        $driverMsg = "Hi {$driver->name}, your driver application has been received. We’ll review and get back to you shortly.";
        $partnerMsg = "Hi {$user->name}, your partner application has been received. We’ll review and get back to you shortly.";

        if ($driver->phone) {
            try {
                $textNg->sendOtp($driver->phone, $driverMsg);
            } catch (\Throwable $e) {
                logError("TextNg SMS failed", $e);
            }

            try {
                $twilio->sendWhatsAppMessage($driver->phone, $driverMsg);
            } catch (\Throwable $e) {
                logError("Twilio WhatsApp failed", $e);
            }
        }

        if ($user->phone) {
            try {
                $textNg->sendOtp($user->phone, $partnerMsg);
            } catch (\Throwable $e) {
                logError("Partner SMS failed", $e);
            }

            try {
                $twilio->sendWhatsAppMessage($user->phone, $partnerMsg);
            } catch (\Throwable $e) {
                logError("Partner WhatsApp failed", $e);
            }
        }

        $driver->license_image_path = Storage::disk('public')->url($driver->license_image_path);
        $driver->profile_photo = Storage::disk('public')->url($driver->profile_photo);
        if ($driver->national_id_image_path) {
            $driver->national_id_image_path = Storage::disk('public')->url($driver->national_id_image_path);
        }

        return successResponse('Partner application submitted successfully', [
            'partner'        => $partner,
            'driver'         => $driver,
            'transport_mode' => $transport,
        ]);
    }


    public function addFleetMember(
        Request $request,
        TextNgService $textNg,
        TwilioService $twilio,
        AddFleetMemberAction $action
    ) {
        $user = Auth::user();

        if (!$user) {
            return failureResponse('Unauthorized. Please login to continue.', 403);
        }

        if (!$user->hasRole('partner')) {
            return failureResponse('Only partners can access this resource.', 403);
        }

        $request->validate([
            'driver_info.license_image'            => 'required|file',
            'driver_info.national_id_image'        => 'required|file',
            'driver_info.profile_photo'            => 'required|file',
            'transport_info.image'                 => 'required|file',
            'transport_info.registration_document' => 'required|file',
        ]);

        try {
            $dto = AddFleetMemberDTO::fromRequest(
                $user,
                array_merge(
                    $request->input('transport_info', []),
                    $request->file('transport_info', [])
                ),
                array_merge(
                    $request->input('driver_info', []),
                    $request->file('driver_info', [])
                )
            );

            $result = $action->execute($dto, $user);
        } catch (\Throwable $e) {
            logError('Failed to add fleet member', $e);
            return failureResponse($e->getMessage(), 422);
        }

        $driver = $result['driver'];
        $transport = $result['transport'];

        /** @var \App\Models\User $user */
        //In-app Notification for user as a driver
        $user->notify(new \App\Notifications\User\DriverApplicationReceivedNotification($driver->name));

        //In-app Notification for user as a partner
        $user->notify(new \App\Notifications\User\FleetAdditionReceivedNotification($user->name));

        // Notify partner
        if ($user->email) {
            Mail::to($user->email)->send(new FleetApplicationUnderReview($driver, $transport));
        }

        // Notify driver
        if ($driver->email) {
            Mail::to($driver->email)->send(new DriverApplicationReceived($driver));
        }

        // Notify admins
        $admins = User::role('admin')->get();
        Notification::send($admins, new NewFleetApplicationNotification($driver, $transport, $user));

        //SMS and WhatsApp messages
        $driverMsg = "Hi {$driver->name}, your driver application has been received. We’ll review and get back to you shortly.";
        $partnerMsg = "Hi {$user->name}, your Fleet Addition has been received. We’ll review and get back to you shortly.";

        if ($driver->phone) {
            try {
                $textNg->sendOtp($driver->phone, $driverMsg);
            } catch (\Throwable $e) {
                logError("TextNg SMS failed", $e);
            }

            try {
                $twilio->sendWhatsAppMessage($driver->phone, $driverMsg);
            } catch (\Throwable $e) {
                logError("Twilio WhatsApp failed", $e);
            }
        }

        if ($user->phone) {
            try {
                $textNg->sendOtp($user->phone, $partnerMsg);
            } catch (\Throwable $e) {
                logError("Partner SMS failed", $e);
            }

            try {
                $twilio->sendWhatsAppMessage($user->phone, $partnerMsg);
            } catch (\Throwable $e) {
                logError("Partner WhatsApp failed", $e);
            }
        }


        $driver->license_image_path = Storage::url($driver->license_image_path);
        $driver->profile_photo = Storage::url($driver->profile_photo);
        if ($driver->national_id_image_path) {
            $driver->national_id_image_path = Storage::url($driver->national_id_image_path);
        }

        return successResponse('Driver and transport added for approval', [
            'driver'    => $driver,
            'transport' => $transport,
        ]);
    }

    public function approveFleetApplication(
        Request $request,
        FleetApplicationDecisionAction $action
    ) {
        $dto = AdminApproveOrRejectDriverDTO::fromRequest($request);

        try {
            $result = $action->execute($dto);

            return successResponse(
                $dto->action === 'approve'
                    ? 'Fleet application approved successfully'
                    : 'Fleet application rejected',
                [
                    'driver' => $result['driver'],
                    'transport' => $result['transport'] ?? null
                ]
            );
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Fleet application approval failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return failureResponse('An error occurred during fleet application approval.', 500);
        }
    }

    public function reviewPartnerApplication(
        Request $request,
        ReviewPartnerApplicationAction $action,
        TextNgService $textNg,
        TwilioService $twilio
    ) {
        try {
            $dto = ReviewPartnerApplicationDTO::fromRequest($request);

            $partner = $action->execute($dto);

            $this->handlePartnerApplicationReviewedEvent(
                new PartnerApplicationReviewedEvent($partner, $dto->applicationStatus === PartnerApplicationStatusEnums::APPROVED),
                $textNg,
                $twilio
            );

            return successResponse('Partner application has been ' . strtolower($dto->applicationStatus->value) . '.');
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), 403, 'review_denied');
        } catch (\Throwable $th) {
            return failureResponse('Failed to review partner application.', 500, 'review_error', $th);
        }
    }


    public function index(Request $request, GetPartnerListAction $action)
    {
        try {
            $dto = PartnerIndexDTO::fromRequest($request);

            $partners = $action->execute($dto);
            $this->handlePartnerListFetchedEvent(
                new PartnerListFetchedEvent(
                    $partners,
                    $partners->total()
                )
            );

            return successResponse('Partner list fetched successfully', $partners);
        } catch (\Throwable $th) {
            return failureResponse('Failed to fetch partners', 500, 'fetch_error', $th);
        }
    }

    public function approvedPartners(Request $request, FetchApprovedPartnersAction $action)
    {
        try {
            $dto = ApprovedPartnersDTO::fromRequest($request);
            $partners = $action->execute($dto);

            return successResponse('Approved partners fetched successfully.', $partners);
        } catch (\Throwable $e) {
            return failureResponse('Failed to fetch approved partners.', 500);
        }
    }

    public function appliedPartners(Request $request, FetchAppliedPartnersAction $action)
    {
        try {
            $dto = AppliedPartnersDTO::fromRequest($request);
            $partners = $action->execute($dto);

            return successResponse('Applied partners fetched successfully.', $partners);
        } catch (\Throwable $e) {
            return failureResponse('Failed to fetch applied partners.', 500);
        }
    }

    public function count()
    {
        try {
            $count = Partner::where('application_status', PartnerApplicationStatusEnums::APPROVED)->count();

            return successResponse('Total number of partners fetched successfully', [
                'total_partners' => $count
            ]);
        } catch (\Throwable $th) {
            return failureResponse('Failed to fetch partner count', 500, 'count_error', $th);
        }
    }

    public function partnerDeliveries(ViewPartnerDeliveriesAction $action)
    {
        try {
            $dto = ViewPartnerDeliveriesDTO::fromAuth();
            $deliveries = $action->execute($dto);

            return successResponse('Deliveries fetched successfully.', $deliveries);
        } catch (\Throwable $th) {
            return failureResponse('Failed to fetch partner deliveries.', 500, 'partner_deliveries_error', $th);
        }
    }

    public function getPartnerDrivers(Request $request, GetPartnerDriversAction $action)
    {
        $user = Auth::user();

        if (!$user) {
            return failureResponse('Unauthorized. Please login to continue.', 403);
        }

        if (!$user->hasRole('partner')) {
            return failureResponse('Only partners can access this resource.', 403);
        }

        $partner = $user->partner;

        if (!$partner) {
            return failureResponse('Partner record not found.', 404);
        }

        $perPage = $request->get('per_page', 10);

        $dto = $action->execute($partner, $perPage);

        return successResponse('Partner drivers retrieved successfully', [
            'total_drivers' => $dto->totalDrivers,
            'drivers'       => $dto->drivers,
            'pagination'    => $dto->pagination,
        ]);
    }


    public function getPartnerTransportModes(
        Request $request,
        GetPartnerTransportModesAction $action
    ) {
        $user = Auth::user();

        if (!$user) {
            return failureResponse('Unauthorized. Please login to continue.', 403);
        }

        if (!$user->hasRole('partner')) {
            return failureResponse('Only partners can access this resource.', 403);
        }

        $partner = $user->partner;

        if (!$partner) {
            return failureResponse('Partner record not found.', 404);
        }

        $perPage = $request->get('per_page', 10); // default to 10

        $dto = $action->execute($partner, $perPage);

        return successResponse('Partner transport modes retrieved successfully', [
            'total_transport_modes' => $dto->totalTransportModes,
            'transport_modes'       => $dto->transportModes,
            'pagination'            => $dto->pagination,
        ]);
    }

    protected function handlePartnerListFetchedEvent(PartnerListFetchedEvent $event)
    {

        logger()->info('Partner list fetched', [
            'total' => $event->total,
            'page' => $event->partners->currentPage()
        ]);
    }

    protected function handlePartnerApplicationReviewedEvent(
        PartnerApplicationReviewedEvent $event,
        TextNgService $textNg,
        TwilioService $twilio
    ) {
        $partner = $event->partner;
        $approved = $event->approved;

        $partnerMessage = $approved
            ? "Hi {$partner->full_name}, your application has been APPROVED. You’re now active."
            : "Hi {$partner->full_name}, we’re sorry—your application has been REJECTED. Contact support for more info.";

        //Notify Partner
        // In-app Notification
        if ($partner->user) {
            $partner->user->notify(
                new \App\Notifications\User\PartnerApplicationDecisionNotification($partner, $approved)
            );
        }

        try {
            Mail::to($partner->email)->send(new PartnerApplicationStatus($partner, $approved));
        } catch (\Throwable $e) {
            logError("Failed to send email to partner", $e);
        }

        try {
            if (!empty($partner->phone)) {
                $textNg->sendOtp($partner->phone, $partnerMessage);
            }
        } catch (\Throwable $e) {
            logError("Failed to send SMS to partner", $e);
        }

        try {
            if (!empty($partner->whatsapp_number)) {
                $twilio->sendWhatsAppMessage($partner->whatsapp_number, $partnerMessage);
            }
        } catch (\Throwable $e) {
            logError("Failed to send WhatsApp to partner", $e);
        }

        //Always check drivers (whether approved or rejected)
        foreach ($partner->transportModes as $mode) {
            $driver = $mode->driver ?? null;

            if ($driver) {
                $driver->application_status = $approved
                    ? DriverApplicationStatusEnums::APPROVED
                    : DriverApplicationStatusEnums::REJECTED;

                $driver->status = $approved
                    ? DriverStatusEnums::ACTIVE
                    : DriverStatusEnums::INACTIVE;

                $driver->save();

                $driverMessage = $approved
                    ? "Hi {$driver->full_name}, your driver application has been APPROVED. You're now active and assigned."
                    : "Hi {$driver->full_name}, we’re sorry—your driver application was REJECTED because the partner’s application was also rejected.";

                // Notify Driver - Email

                $action = $approved ? 'approve' : 'reject';
                //in-app Notification
                if ($driver->user) {
                    $driver->user->notify(new DriverApplicationDecisionNotification($driver, $action));
                }

                try {
                    Mail::to($driver->email)->send(
                        new DriverApplicationDecision($driver, $approved ? 'approve' : 'reject')
                    );
                } catch (\Throwable $e) {
                    logError("Failed to send driver application email", $e);
                }

                // SMS
                try {
                    if (!empty($driver->phone)) {
                        $textNg->sendOtp($driver->phone, $driverMessage);
                    }
                } catch (\Throwable $e) {
                    logError("Failed to send SMS to driver", $e);
                }

                // WhatsApp
                try {
                    if (!empty($driver->whatsapp_number)) {
                        $twilio->sendWhatsAppMessage($driver->whatsapp_number, $driverMessage);
                    }
                } catch (\Throwable $e) {
                    logError("Failed to send WhatsApp to driver", $e);
                }
            }
        }
    }


    public function partnerEarnings(Request $request, GetPartnerEarningsAction $action)
    {
        try {
            $partner = $request->user();

            $dto = $action->execute($partner);

            event(new PartnerEarningsViewed($partner));

            return successResponse("Partner earnings fetched successfully", $dto->toArray());
        } catch (\Throwable $th) {
            return failureResponse("Failed to fetch partner earnings", 500, "PartnerEarningsError", $th);
        }
    }
}
