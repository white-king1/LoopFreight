<?php

namespace App\Http\Controllers\Api;



use App\Models\User;
use App\Models\Driver;
use App\Models\Delivery;
use App\Models\Commission;
use Illuminate\Http\Request;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\Services\PaystackService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\DTOs\Driver\AcceptDeliveryDTO;
use App\DTOs\Driver\AppliedDriversDTO;
use App\DTOs\Driver\DriverEarningsDTO;
use App\DTOs\Driver\ShowDirectionsDTO;
use App\DTOs\Driver\ApprovedDriversDTO;
use App\DTOs\Driver\MarkAsDeliveredDTO;
use App\Mail\DriverApplicationReceived;
use App\DTOs\Driver\DriverApplicationDTO;
use App\DTOs\Ratings\GetDriverRatingsDTO;
use App\DTOs\Driver\AssignedDeliveriesDTO;
use App\Enums\DriverApplicationStatusEnums;
use App\Actions\Driver\AcceptDeliveryAction;
use App\Actions\Driver\ShowDirectionsAction;
use App\DTOs\Driver\ApplyAsDriverByAdminDTO;
use App\DTOs\Driver\DriverDeliveryCountsDTO;
use App\DTOs\Driver\GetDriversByCategoryDTO;
use App\Events\Driver\DriverEarningsFetched;
use Illuminate\Support\Facades\Notification;
use App\Actions\Driver\AdminListDriversAction;
use App\Actions\Driver\GetDriverEarningsAction;
use App\Actions\Ratings\GetDriverRatingsAction;
use App\Events\Driver\DriverRequestedDirections;
use App\Actions\Driver\FetchAppliedDriversAction;
use App\Actions\Driver\ApplyAsDriverByAdminAction;
use App\Actions\Driver\FetchApprovedDriversAction;
use App\Actions\Driver\GetDriversByCategoryAction;
use App\DTOs\Driver\AdminApproveOrRejectDriverDTO;
use App\Actions\Driver\GetAssignedDeliveriesAction;
use App\Actions\Driver\GetDriverDeliveryCountsAction;
use App\Actions\Driver\MarkDeliveryAsDeliveredAction;
use App\Actions\Driver\SubmitDriverApplicationAction;
use App\Actions\Driver\AdminApproveOrRejectDriverAction;
use App\Notifications\Admin\NewDriverApplicationNotification;

class DriverController extends Controller
{
    public function driverApplicationForm(Request $request, SubmitDriverApplicationAction $action, TextNgService $textNg, TwilioService $twilio)
    {
        $user = Auth::user();

        if (Driver::where('user_id', $user->id)->exists()) {
            return failureResponse('You have already submitted a driver application.', 403);
        }

        $dto = DriverApplicationDTO::fromRequest($request);
        $driver = $action->execute($dto, $user);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        //In-app Notification for user
        $user->notify(new \App\Notifications\User\DriverApplicationReceivedNotification($driver->name));


        // Notify user
        if ($driver->email) {
            try {
                Mail::to($driver->email)->send(new DriverApplicationReceived($driver));
            } catch (\Throwable $e) {
                logError("Driver mail failed", $e);
            }
        }

        // Notify admins
        $admins = User::role('admin')->get();
        Notification::send($admins, new NewDriverApplicationNotification($driver));

        // Send SMS and WhatsApp
        $message = "Hi {$driver->name}, your driver application has been received. We’ll review and get back to you shortly.";

        if ($driver->phone) {
            try {
                $textNg->sendOtp($driver->phone, $message);
            } catch (\Throwable $e) {
                logError("TextNg SMS failed", $e);
            }

            try {
                $twilio->sendWhatsAppMessage($driver->phone, $message);
            } catch (\Throwable $e) {
                logError("Twilio WhatsApp failed", $e);
            }
        }

        return successResponse('Driver application submitted successfully', $driver);
    }

    public function verifyBankAccount(Request $request, PaystackService $paystack)
    {
        $request->validate([
            'bank_code' => 'required|string',
            'account_number' => 'required|string|max:20',
        ]);

        $result = $paystack->resolveAccountName(
            $request->input('account_number'),
            $request->input('bank_code')
        );

        if (! $result['success']) {
            return failureResponse("Could not verify bank account: {$result['error']}", 422);
        }

        $accountName = $result['account_name'];

        // Compare with user profile
        $user = $request->user();
        if (strcasecmp(trim($user->name), trim($accountName)) !== 0) {
            return response()->json([
                'status' => false,
                'message' => 'Account name does not match profile name. Please update your profile name.',
                'account_name' => $accountName,
                'profile_name' => $user->name,
            ], 422);
        }

        return successResponse('Bank account verified successfully.', [
            'account_name' => $accountName,
        ]);
    }


    public function listBanks(PaystackService $paystack)
    {
        $banks = $paystack->getBanks();

        if (!$banks) {
            return failureResponse('Could not fetch banks from Paystack.', 500);
        }

        return successResponse('Banks fetched successfully', $banks);
    }


    public function adminApproveOrRejectDriver(Request $request, AdminApproveOrRejectDriverAction $action)
    {
        $dto = AdminApproveOrRejectDriverDTO::fromRequest($request);

        $driver = $action->execute($dto);

        return successResponse("Driver application has been {$dto->action}ed.", $driver);
    }

    public function assignedDeliveries(
        Request $request,
        GetAssignedDeliveriesAction $deliveriesAction
    ) {
        try {
            $dto = AssignedDeliveriesDTO::fromAuth();
            $perPage = $request->get('per_page', 10);

            $deliveries = $deliveriesAction->execute($dto, $perPage);

            return successResponse(
                "All deliveries assigned to the driver retrieved.",
                $deliveries
            );
        } catch (\Throwable $th) {
            return failureResponse("Failed to fetch assigned deliveries.", 500, 'driver_assigned_deliveries_error', $th);
        }
    }

    public function deliveryCounts(GetDriverDeliveryCountsAction $action)
    {
        try {
            $dto = DriverDeliveryCountsDTO::fromAuth();
            $counts = $action->execute($dto);

            return successResponse(
                "Driver delivery counts retrieved successfully.",
                $counts
            );
        } catch (\Throwable $th) {
            return failureResponse("Failed to fetch delivery counts.", 500, 'driver_delivery_counts_error', $th);
        }
    }

    public function acceptDelivery(string $id, AcceptDeliveryAction $action)
    {
        try {
            $dto = AcceptDeliveryDTO::fromId($id);
            $delivery = $action->execute($dto);

            return successResponse("Delivery accepted. Status updated to in transit.", $delivery);
        } catch (\Throwable $th) {
            return failureResponse("Failed to accept delivery", 422, 'accept_delivery_error', $th);
        }
    }

    public function markAsDelivered($id, MarkDeliveryAsDeliveredAction $action)
    {
        try {
            $dto = MarkAsDeliveredDTO::from($id);
            $delivery = $action->execute($dto);

            return successResponse("Delivery has been delivered. Awaiting sender confirmation.", $delivery);
        } catch (\Throwable $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 500);
        }
    }

    public function adminViewListDrivers(AdminListDriversAction $action)
    {
        $perPage = request()->get('per_page', 10);
        $drivers = $action->execute($perPage);

        $drivers->getCollection()->transform(function ($driver) {
            return $driver->toArray();
        });

        return successResponse('Driver list fetched successfully', $drivers);
    }


    public function applyAsDriverByAdmin(Request $request, TextNgService $textNg, TwilioService $twilio)
    {
        $dto = ApplyAsDriverByAdminDTO::fromRequest($request);
        $driver = app(ApplyAsDriverByAdminAction::class)->execute($dto, $textNg, $twilio);

        return successResponse('Driver application submitted successfully', $driver);
    }


    public function approvedDrivers(Request $request, FetchApprovedDriversAction $action)
    {
        try {
            $dto = ApprovedDriversDTO::fromRequest($request);
            $drivers = $action->execute($dto);

            return successResponse('Approved drivers fetched successfully.', $drivers);
        } catch (\Throwable $e) {
            return failureResponse('Failed to fetch approved drivers.', 500);
        }
    }

    public function appliedDrivers(Request $request, FetchAppliedDriversAction $action)
    {
        try {
            $dto = AppliedDriversDTO::fromRequest($request);
            $drivers = $action->execute($dto);

            return successResponse('drivers applications fetched successfully.', $drivers);
        } catch (\Throwable $e) {
            return failureResponse('Failed to fetch drivers applications.', 500);
        }
    }

    public function driverCount()
    {
        try {
            $count = Driver::where('application_status', DriverApplicationStatusEnums::APPROVED)->count();

            return successResponse('Total number of approved drivers fetched successfully', [
                'total_approved_drivers' => $count
            ]);
        } catch (\Throwable $th) {
            return failureResponse('Failed to fetch approved driver count', 500, 'count_error', $th);
        }
    }

    public function getDriversByCategory(Request $request)
    {
        $dto = GetDriversByCategoryDTO::fromRequest($request);

        $drivers = GetDriversByCategoryAction::execute($dto);

        return response()->json($drivers);
    }

    public function __invoke(Request $request, GetDriverEarningsAction $action)
    {
        $user = Auth::user();

        if (!$user || !$user->driver) {
            return failureResponse("Unauthorized. Driver account required.", 403);
        }

        $driverCommission = Commission::where('role', 'driver')->value('percentage') ?? 0;

        $dto = new DriverEarningsDTO(
            driverId: $user->driver->id,
            commissionPercentage: $driverCommission
        );

        $earnings = $action->execute($dto);

        event(new DriverEarningsFetched($dto->driverId, $earnings));

        return successResponse("Driver earnings fetched successfully", $earnings);
    }

    public function showDirections(Request $request, ShowDirectionsAction $action)
    {
        try {
            $dto = ShowDirectionsDTO::fromRequest($request->only('delivery_id', 'pickup_location'));
            $data = $action->execute($dto);

            event(new DriverRequestedDirections($dto->user, $dto->pickupLocation));

            return successResponse("Directions fetched successfully.", $data);
        } catch (\Throwable $th) {
            return failureResponse("Failed to fetch directions", 422, 'directions_error', $th);
        }
    }


    public function getDriverRatings(Request $request, GetDriverRatingsAction $action)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('driver')) {
            return failureResponse("Unauthorized. Only drivers can view ratings.", 403);
        }
        try {
            $dto = new GetDriverRatingsDTO(
                driverId: $user->id,
                perPage: $request->get('per_page', 10),
            );

            $ratings = $action->execute($dto);

            return successResponse("Driver ratings retrieved successfully.", $ratings);
        } catch (\Throwable $e) {
            return failureResponse($e->getMessage(), 400);
        }
    }
}
