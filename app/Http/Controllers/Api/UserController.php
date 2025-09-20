<?php

namespace App\Http\Controllers\Api;

use App\Models\Delivery;
use Illuminate\Http\Request;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\DTOs\Ratings\RateDriverDTO;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Actions\Ratings\RateDriverAction;
use App\DTOs\Sender\ConfirmDeliveryCompletionDTO;
use App\Actions\Sender\ConfirmDeliveryCompletionAction;

class UserController extends Controller
{
    public function myNotifications(Request $request)
    {
        try {
            $notifications = Auth::user()->notifications()->latest()->get();
            return successResponse('Notifications fetched successfully', $notifications);
        } catch (\Throwable $th) {
            return failureResponse('Failed to fetch notifications', 500, 'FETCH_NOTIFICATIONS_ERROR', $th);
        }
    }


    public function confirmAsCompleted(
        $id,
        TextNgService $textNg,
        TwilioService $twilio,
        ConfirmDeliveryCompletionAction $action
    ) {
        $user = Auth::user();

        if (!$user) {
            return failureResponse("Unauthorized. You must be logged in to confirm delivery.", 403);
        }

        try {
            $dto = new ConfirmDeliveryCompletionDTO(
                deliveryId: $id,
                customerId: $user->id
            );

            $action->execute($dto, $textNg, $twilio);

            return successResponse("Delivery is completed.");
        } catch (\Throwable $e) {
            return failureResponse($e->getMessage(), 404);
        }
    }


    public function rateDriver(Request $request, RateDriverAction $action)
    {
        $user = Auth::user();

        if (!$user) {
            return failureResponse("Unauthorized. You must be logged in.", 403);
        }

        $validated = $request->validate([
            'delivery_id' => 'required|exists:deliveries,id',
            'rating'      => 'required|integer|min:1|max:5',
            'comment'     => 'nullable|string|max:500',
        ]);

        try {
            $delivery = Delivery::findOrFail($validated['delivery_id']);
            $driverUserId = optional($delivery->driver)->user_id;

            if ($user->id === $driverUserId) {
                return failureResponse("You cannot rate yourself.", 403);
            }
            $dto = new RateDriverDTO(
                deliveryId: $delivery->id,
                customerId: $user->id,
                driverId: $driverUserId,
                rating: $validated['rating'],
                comment: $validated['comment'] ?? null,
            );

            $rating = $action->execute($dto);

            return successResponse("Driver rated successfully.", $rating);
        } catch (\Throwable $e) {
            return failureResponse($e->getMessage(), 400);
        }
    }
}
