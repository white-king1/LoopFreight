<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\DTOs\Payout\PayoutDTO;
use App\DTOs\Payout\ListPayoutsDTO;
use App\Actions\Payout\PayoutAction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PayoutResource;
use App\Actions\Payout\ListPayoutsAction;

class PayoutController extends Controller
{
    public function requestPayout(Request $request, PayoutAction $action)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000'
        ]);

        $user = Auth::user();

        try {
            $dto = new PayoutDTO(
                user: $user,
                amount: $request->amount
            );

            $payout = $action->execute($dto);

            return successResponse("Payout request submitted successfully.", $payout);
        } catch (\Throwable $e) {
            return failureResponse($e->getMessage(), 400);
        }
    }


    public function index(Request $request, ListPayoutsAction $action)
    {
        $dto = ListPayoutsDTO::fromRequest($request);

        $payouts = $action->execute($dto);

        return successResponse(
            "Payouts retrieved successfully",
            PayoutResource::collection($payouts)->response()->getData(true)
        );
    }
}
