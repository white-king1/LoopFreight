<?php

namespace App\Http\Controllers\Api;

use App\Models\Investor;
use Illuminate\Http\Request;
use App\Models\InvestmentPlan;
use App\Enums\InvestorStatusEnums;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\DTOs\Investor\InvestorListDTO;
use App\DTOs\Investor\InvestmentPlanDTO;
use App\DTOs\Investor\AppliedInvestorsDTO;
use App\DTOs\Investor\ApprovedInvestorsDTO;
use App\Events\Investor\InvestorListViewed;
use App\DTOs\Investor\InvestorApplicationDTO;
use App\Enums\InvestorApplicationStatusEnums;
use App\DTOs\Investor\UpdateInvestmentPlanDTO;
use App\Actions\Investor\GetInvestorListAction;
use App\Actions\Investor\GetInvestorEarningsAction;
use App\Actions\Investor\StoreInvestmentPlanAction;
use App\Actions\Investor\DeleteInvestmentPlanAction;
use App\Actions\Investor\UpdateInvestmentPlanAction;
use App\Actions\Investor\FetchAppliedInvestorsAction;
use App\Actions\Investor\FetchApprovedInvestorsAction;
use App\DTOs\Investor\AdminApproveOrRejectInvestorDTO;
use App\Actions\Investor\StoreInvestorApplicationAction;
use App\Actions\Investor\InvestorApplicationDecisionAction;

class InvestorController extends Controller
{
    public function investorApplicationForm(Request $request, StoreInvestorApplicationAction $action)
    {
        try {
            $user = Auth::user();

            if (! $user) {
                return failureResponse('Unauthorized. Please login to apply.', 401, 'UNAUTHORIZED');
            }

            $dto = InvestorApplicationDTO::fromRequest($request->all(), $user);
            $application = $action->execute($dto);

            return successResponse('Investor application successful.', $application);
        } catch (\Throwable $th) {
            return failureResponse(
                'Unable to process investor application.',
                400,
                'INVESTOR_APPLICATION_ERROR',
                $th
            );
        }
    }

    public function decideInvestorApplication(Request $request, InvestorApplicationDecisionAction $action)
    {
        try {
            $dto = AdminApproveOrRejectInvestorDTO::fromRequest($request);

            $investor = \App\Models\Investor::findOrFail($dto->investorId);

            // Ensure investor is active
            if ($investor->status !== InvestorStatusEnums::ACTIVE) {
                return failureResponse('Only active investors can be approved or rejected.', 403);
            }

            // Prevent changing a final decision
            if (
                ($investor->application_status === InvestorApplicationStatusEnums::APPROVED && $dto->action === 'reject') ||
                ($investor->application_status === InvestorApplicationStatusEnums::REJECTED && $dto->action === 'approve')
            ) {
                return failureResponse('This application has already been decided and cannot be changed.', 403);
            }

            $updatedInvestor = $action->execute($dto);

            return successResponse("Investor application has been {$dto->action}d.", $updatedInvestor);
        } catch (\Throwable $th) {
            return failureResponse(
                'Failed to process investor application decision.',
                400,
                'INVESTOR_DECISION_ERROR',
                $th
            );
        }
    }

    public function index(Request $request, GetInvestorListAction $action)
    {
        $dto = new InvestorListDTO($request->all());

        $investors = $action->execute($dto);

        event(new InvestorListViewed($request->only('status')));

        return successResponse('Investors retrieved successfully', $investors);
    }


    public function investorCount()
    {
        try {
            $count = Investor::where('application_status', InvestorApplicationStatusEnums::APPROVED)->count();

            return successResponse('Total number of investors fetched successfully', [
                'total_investors' => $count
            ]);
        } catch (\Throwable $th) {
            return failureResponse('Failed to fetch investor count', 500, 'count_error', $th);
        }
    }

    public function approvedInvestors(Request $request, FetchApprovedInvestorsAction $action)
    {
        try {
            $dto = ApprovedInvestorsDTO::fromRequest($request);
            $investors = $action->execute($dto);

            return successResponse('Approved investors fetched successfully.', $investors);
        } catch (\Throwable $e) {
            Log::error('Error fetching approved investors', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return failureResponse('Failed to fetch approved investors.', 500);
        }
    }
    public function appliedInvestors(Request $request, FetchAppliedInvestorsAction $action)
    {
        try {
            $dto = AppliedInvestorsDTO::fromRequest($request);
            $investors = $action->execute($dto);

            return successResponse('Applied investors fetched successfully.', $investors);
        } catch (\Throwable $e) {
            Log::error('Error fetching applied investors', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return failureResponse('Failed to fetch applied investors.', 500);
        }
    }

    public function investorEarnings(Request $request, GetInvestorEarningsAction $action)
    {
        $investor = $request->user();

        $dto = $action->execute($investor);


        return successResponse("Investor earnings fetched successfully", $dto->toArray());
    }

    // INVESTMENT PLANS STARTS HERE
    public function viewInvestmentPlans()
    {
        $plans = InvestmentPlan::orderBy('amount', 'asc')->get()->map(function ($plan) {
            return [
                'id' => $plan->id,
                'label' => "{$plan->name} – ₦" . number_format($plan->amount, 2),
                'value' => $plan->id,
                'amount' => $plan->amount,
            ];
        });

        return successResponse('Plans fetched', $plans);
    }



    public function storeInvestmentPlans(Request $request, StoreInvestmentPlanAction $action)
    {
        $dto = InvestmentPlanDTO::fromRequest($request->all());
        $plan = $action->execute($dto);

        return successResponse('Plan created', $plan);
    }

    public function updateInvestmentPlans(Request $request, $id, UpdateInvestmentPlanAction $action)
    {
        $dto = UpdateInvestmentPlanDTO::fromRequest($request->all());
        $plan = $action->execute($dto, $id);

        return successResponse('Plan updated', $plan);
    }

    public function destroyInvestmentPlans($id, DeleteInvestmentPlanAction $action)
    {
        $action->execute($id);
        return successResponse('Plan deleted');
    }

    // INVESTMENT PLANS ENDS HERE
}
