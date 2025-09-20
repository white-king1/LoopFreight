<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function adminNotifications(Request $request)
    {
        $admin = Auth::user();

        if (! $admin || ! $admin->hasRole('admin')) {
            return failureResponse(
                'Unauthorized access. Only admins can view these notifications.',
                403,
                'unauthorized'
            );
        }

        $perPage = $request->input('per_page', 10);

        $notifications = $admin->notifications()
            ->whereIn('type', [
                \App\Notifications\Admin\NewDriverApplicationNotification::class,
                \App\Notifications\Admin\NewPartnerApplicationNotification::class,
                \App\Notifications\Admin\NoAvailableDriverNotification::class,
                \App\Notifications\Admin\DeliveryMarkedCompletedNotification::class,

            ])
            ->latest()
            ->paginate($perPage);

        return successResponse(
            'Admin notifications fetched successfully.',
            $notifications
        );
    }

    public function userNotifications(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return failureResponse(
                'Unauthorized access. Please log in to view notifications.',
                403,
                'unauthorized'
            );
        }

        $perPage = $request->get('per_page', 10);

        $notifications = $user->notifications()
            ->whereIn('type', [
                \App\Notifications\User\PendingWalletDebitNotification::class,
                \App\Notifications\User\UserWalletCreditedNotification::class,
                \App\Notifications\User\UserWalletDebitedNotification::class,
                \App\Notifications\User\DriverApplicationReceivedNotification::class,
                \App\Notifications\User\PartnerApplicationReceivedNotification::class,
                \App\Notifications\User\InvestorApplicationReceivedNotification::class,
                \App\Notifications\User\DisputeSubmittedNotification::class,
                \App\Notifications\User\DisputeStatusUpdatedNotification::class,
                \App\Notifications\User\DriverAssignedNotification::class,
                \App\Notifications\User\CustomerAssignedDriverNotification::class,
                \App\Notifications\User\CustomerNoDriverYetNotification::class,
                \App\Notifications\User\DeliveryMarkedAsDeliveredNotification::class,
                \App\Notifications\User\DeliveryCompletedNotification::class,
                \App\Notifications\User\InvestmentPaymentSuccessfulNotification::class,
                \App\Notifications\User\DriverApplicationDecisionNotification::class,
                \App\Notifications\User\DriverAssignedToTransportNotification::class,
                \App\Notifications\User\DriverUnassignedFromTransportNotification::class,
                \App\Notifications\User\DriverAssignedToDeliveryNotification::class,
                \App\Notifications\User\DriverUnassignedFromDeliveryNotification::class,
                \App\Notifications\User\DeliveryAssignedToCustomerNotification::class,
                \App\Notifications\User\DeliveryReassignedToCustomerNotification::class,
                \App\Notifications\User\FleetAdditionReceivedNotification::class,
                \App\Notifications\User\FleetApplicationDecisionNotification::class,
                \App\Notifications\User\PartnerApplicationDecisionNotification::class,
                \App\Notifications\User\InvestorApplicationDecisionNotification::class,
                \App\Notifications\DriverRatedNotification::class,
                \App\Notifications\PayoutInitiatedNotification::class,


            ])
            ->latest()
            ->paginate($perPage);

        return successResponse('User notifications fetched successfully.', $notifications);
    }
}
