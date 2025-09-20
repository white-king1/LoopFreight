<?php

namespace App\Http\Controllers\Api;


use App\Models\Wallet;
use Illuminate\Http\Request;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\DTOs\Wallet\BulkDebitDTO;
use App\Models\WalletTransaction;
use App\DTOs\Wallet\BulkCreditDTO;
use App\Models\PendingWalletDebit;
use App\DTOs\Wallet\DebitWalletDTO;
use App\DTOs\Wallet\CreditWalletDTO;
use App\Http\Controllers\Controller;
use App\DTOs\Wallet\UserTransactionsDTO;
use App\Actions\Wallet\DebitWalletAction;
use App\Enums\WalletTransactionTypeEnums;
use App\Actions\Wallet\CreditWalletAction;
use App\Enums\WalletTransactionStatusEnums;
use App\Actions\Wallet\BulkDebitWalletsAction;
use App\Actions\Wallet\BulkCreditWalletsAction;
use App\Actions\Wallet\GetUserTransactionsAction;


class WalletTransactionController extends Controller
{
    public function credit(
        Request $request,
        TextNgService $textNg,
        TwilioService $twilio,
        CreditWalletAction $action
    ) {
        $validated = $request->validate([
            'account_number' => 'required|exists:wallets,account_number',
            'amount'         => 'required|numeric|min:0.01',
            'description'    => 'nullable|string',
            'method'         => 'nullable|string',
        ]);

        try {
            $dto = new CreditWalletDTO($validated);
            $result = $action->execute($dto, $textNg, $twilio);

            return successResponse('Wallet credited successfully.', $result);
        } catch (\Throwable $th) {
            return failureResponse('Failed to credit wallet.', 500, 'wallet_credit_error', $th);
        }
    }

    public function debit(
        Request $request,
        TextNgService $textNg,
        TwilioService $twilio,
        DebitWalletAction $action
    ) {
        $validated = $request->validate([
            'account_number' => 'required|exists:wallets,account_number',
            'amount'         => 'required|numeric|min:0.01',
            'description'    => 'nullable|string',
            'method'         => 'nullable|string',
        ]);

        try {
            $dto = new DebitWalletDTO($validated);
            $result = $action->execute($dto, $textNg, $twilio);

            return successResponse('Wallet debited successfully.', $result);
        } catch (\Throwable $th) {
            $message = $th->getMessage() === 'Insufficient funds'
                ? 'Insufficient funds.'
                : 'Failed to debit wallet.';

            return failureResponse($message, 422, 'wallet_error', $th);
        }
    }


    public function adminCredit(
        Request $request,
        TextNgService $textNg,
        TwilioService $twilio,
        CreditWalletAction $action
    ) {
        $validated = $request->validate([
            'account_number' => 'required|exists:wallets,account_number',
            'amount'         => 'required|numeric|min:0.01',
            'description'    => 'nullable|string',
            'method'         => 'nullable|string',
        ]);

        try {
            $dto = new CreditWalletDTO($validated);
            $result = $action->execute($dto, $textNg, $twilio);

            return successResponse('Wallet credited successfully.', $result);
        } catch (\Throwable $th) {
            return failureResponse('Failed to credit wallet.', 500, 'wallet_credit_error', $th);
        }
    }

    public function adminDebit(
        Request $request,
        TextNgService $textNg,
        TwilioService $twilio,
        DebitWalletAction $action
    ) {
        $validated = $request->validate([
            'account_number' => 'required|exists:wallets,account_number',
            'amount'         => 'required|numeric|min:0.01',
            'description'    => 'nullable|string',
            'method'         => 'nullable|string',
        ]);

        try {
            $dto = new DebitWalletDTO($validated);
            $result = $action->execute($dto, $textNg, $twilio);

            return successResponse('Wallet debited successfully.', $result);
        } catch (\Throwable $th) {
            $message = $th->getMessage() === 'Insufficient funds'
                ? 'Insufficient funds.'
                : 'Failed to debit wallet.';

            return failureResponse($message, 422, 'wallet_error', $th);
        }
    }



    public function bulkCredit(Request $request, BulkCreditWalletsAction $action)
    {
        $validated = $request->validate([
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'method'      => 'nullable|string',
        ]);

        try {
            $dto = new BulkCreditDTO($validated);
            $action->execute($dto);

            return successResponse('Bulk credit applied to all wallets.');
        } catch (\Throwable $th) {
            return failureResponse('Failed to bulk credit wallets.', 500, 'bulk_credit_error', $th);
        }
    }

    public function bulkDebit(Request $request, BulkDebitWalletsAction $action)
    {
        $validated = $request->validate([
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'method'      => 'nullable|string',
        ]);

        try {
            $dto = new BulkDebitDTO($validated);
            $failedUsers = $action->execute($dto);

            $message = 'Bulk debit completed.';
            if ($failedUsers) {
                $message .= ' Some wallets had insufficient funds.';
            }

            return successResponse($message, [
                'failed_user_ids' => $failedUsers,
            ]);
        } catch (\Throwable $th) {
            return failureResponse('Failed to process bulk debit.', 500, 'bulk_debit_error', $th);
        }
    }



    private function processPendingDebits(Wallet $wallet)
    {
        $pendingDebits = PendingWalletDebit::where('wallet_id', $wallet->id)->get();

        foreach ($pendingDebits as $pending) {
            if ($wallet->available_balance >= $pending->amount) {
                $wallet->available_balance -= $pending->amount;
                $wallet->total_balance     -= $pending->amount;
                $wallet->save();

                WalletTransaction::create([
                    'wallet_id'   => $wallet->id,
                    'user_id'     => $wallet->user_id,
                    'type'        => WalletTransactionTypeEnums::DEBIT,
                    'amount'      => $pending->amount,
                    'description' => $pending->description,
                    'reference'   => $pending->reference,
                    'status'      => WalletTransactionStatusEnums::SUCCESS,
                    'method'      => $pending->method,
                ]);

                $pending->delete();
            }
        }
    }

    public function userTransactions(Request $request, GetUserTransactionsAction $transactionsAction)
    {
        try {
            $dto = UserTransactionsDTO::fromAuth();
            $perPage = $request->get('per_page', 10);

            $transactions = $transactionsAction->execute($dto, $perPage);

            return successResponse(
                "User wallet transactions retrieved successfully.",
                $transactions
            );
        } catch (\Throwable $th) {
            return failureResponse(
                "Failed to fetch user wallet transactions.",
                500,
                'user_wallet_transactions_error',
                $th
            );
        }
    }
}
