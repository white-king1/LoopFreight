<?php

namespace App\Http\Controllers\Api;

use Throwable;
use App\Models\Delivery;
use App\Models\ApiClient;
use Illuminate\Http\Request;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\Http\Controllers\Controller;
use App\DTOs\Delivery\CancelDeliveryDTO;
use App\DTOs\ApiClient\BlockApiClientDTO;
use App\DTOs\Delivery\ShanonoBookDeliveryDTO;
use App\Actions\Delivery\CancelDeliveryAction;
use App\DTOs\Delivery\ExternalBookDeliveryDTO;
use App\DTOs\Delivery\ShanonoTrackDeliveryDTO;
use App\Actions\ApiClient\BlockApiClientAction;
use App\DTOs\Delivery\ExternalTrackDeliveryDTO;
use App\DTOs\Delivery\ExternalUpdateDeliveryDTO;
use App\Actions\Delivery\ShanonoBookDeliveryAction;
use App\Actions\Delivery\ExternalBookDeliveryAction;
use App\Actions\Delivery\ShanonoTrackDeliveryAction;
use App\Actions\Delivery\ExternalTrackDeliveryAction;
use App\Actions\Delivery\ExternalUpdateDeliveryAction;
use App\DTOs\Sender\ExternalConfirmDeliveryCompletionDTO;
use App\Actions\Sender\ExternalConfirmDeliveryCompletionAction;


class ExternalDeliveryController extends Controller
{
    public function book(ApiClient $apiClient, ExternalBookDeliveryAction $action)
    {
        try {
            $dto = ExternalBookDeliveryDTO::fromRequest(request(), $apiClient);

            $delivery = $action->execute($dto);

            return successResponse('Delivery created successfully.', $delivery);
        } catch (Throwable $th) {
            return failureResponse($th->getMessage(), 500, null, $th);
        }
    }

    public function shanonoBook(ApiClient $apiClient, ShanonoBookDeliveryAction $action)
    {
        try {
            $dto = ShanonoBookDeliveryDTO::fromRequest(request(), $apiClient);

            // Action now returns both
            $result = $action->execute($dto);

            return successResponse('Delivery & Payment created successfully.', $result);
        } catch (\Throwable $th) {
            return failureResponse($th->getMessage(), 500, null, $th);
        }
    }

    public function shanonoTrack(ApiClient $apiClient, ShanonoTrackDeliveryAction $action)
    {
        try {
            $dto = ShanonoTrackDeliveryDTO::fromRequest(request(), $apiClient);

            $result = $action->execute($dto);

            return successResponse('Delivery status fetched successfully.', $result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return failureResponse($e->getMessage(), 422, $e->errors());
        } catch (\Throwable $th) {
            return failureResponse($th->getMessage(), 500, null, $th);
        }
    }

    public function update(ApiClient $apiClient, Delivery $delivery, ExternalUpdateDeliveryAction $action)
    {
        try {
            $dto = ExternalUpdateDeliveryDTO::fromRequest(request(), $apiClient, $delivery);

            $updated = $action->execute($dto);

            return successResponse('Delivery updated successfully.', $updated);
        } catch (Throwable $th) {
            return failureResponse($th->getMessage(), 500, null, $th);
        }
    }

    public function track(Request $request)
    {
        try {
            $dto = ExternalTrackDeliveryDTO::fromRequest($request);

            $delivery = app(ExternalTrackDeliveryAction::class)->execute($dto);

            return successResponse('Delivery tracked successfully', [
                'tracking_number' => $delivery->tracking_number,
                'status'          => $delivery->status,
                'pickup'          => $delivery->pickup_address,
                'dropoff'         => $delivery->dropoff_address,
                'driver'          => $delivery->driver?->only(['id', 'name', 'phone']),
                'updated_at'      => $delivery->updated_at,
            ]);
        } catch (\Throwable $e) {
            return failureResponse($e->getMessage());
        }
    }

    public function cancel(string $id, CancelDeliveryAction $action)
    {
        try {
            $dto = CancelDeliveryDTO::fromRequest($id);

            $action->execute($dto);

            return successResponse('Delivery cancelled successfully.');
        } catch (\Throwable $th) {
            return failureResponse('Failed to cancel delivery.', 500, 'cancel_error', $th);
        }
    }

    public function externalConfirmDelivery(
        Request $request,
        TextNgService $textNg,
        TwilioService $twilio,
        ApiClient $apiClient
    ) {
        $dto = new ExternalConfirmDeliveryCompletionDTO(
            trackingNumber: $request->input('tracking_number')
        );

        $delivery = app(ExternalConfirmDeliveryCompletionAction::class)
            ->execute($dto, $apiClient, $textNg, $twilio);

        return successResponse('External delivery confirmed successfully.', $delivery);
    }


    public function block(Request $request, BlockApiClientAction $action)
    {
        $dto = BlockApiClientDTO::fromRequest($request);
        $client = $action->execute($dto);

        $status = $dto->block ? 'blocked' : 'unblocked';

        return successResponse("API client {$status} successfully.", $client);
    }
}
