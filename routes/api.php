<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\PayoutController;
use App\Http\Controllers\Api\DisputeController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\InvestorController;
use App\Http\Controllers\Api\ApiClientController;
use App\Http\Controllers\Api\ExternalAuthController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\TransportModeController;
use App\Http\Controllers\Api\DriverLocationController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\Api\ExternalPaymentController;
use App\Http\Controllers\Api\ExternalDeliveryController;
use App\Http\Controllers\Api\CommissionSettingController;
use App\Http\Controllers\Api\InvestmentPaymentController;
use App\Http\Controllers\Api\WalletTransactionController;
use App\Http\Controllers\Api\FundReconciliationController;
use App\Http\Controllers\Api\Admin\TransportPricingController;





Route::get('/', function () {
    $message = 'Welcome to Loop Freight App';
    if (config('app.env') === 'production') {
        $message .= '. This API is in production environment';
    } else {
        $message .= '. This API is in development environment.';
    }

    return response()->json([
        'status' => 'success',
        'data'   => ['message' => $message],
    ]);
})->name('index');

Route::post('/external-auth', [ExternalAuthController::class, 'authenticate']);


// Shared route (guest + auth) for user to verify either email,phone or whatsapp_number otp
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);


Route::middleware('guest')->group(function () {

    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::post('/resend-verification-otp', [AuthController::class, 'resendVerificationOtp']);

    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    // TRACK DELIVERY
    Route::post('/track-delivery', [DeliveryController::class, 'showByTrackingNumber']);
});

Route::prefix('external')
    ->middleware(['api.key', 'check.apiclient.blocked', 'throttle:' . env('PARTNER_RATE_LIMIT', 120) . ',1'])
    ->group(function () {
        Route::post('/book-delivery', [ExternalDeliveryController::class, 'book']);

        // FOR SHANONO BANK ONLY STARTS HERE
        Route::post('/shanono/book-delivery', [ExternalDeliveryController::class, 'shanonoBook']);
        Route::post('/shanono/track-delivery', [ExternalDeliveryController::class, 'shanonoTrack']);

        Route::get('/shanono/fund-reconciliations', [FundReconciliationController::class, 'viewFunds']);

        Route::post('/shanono/fund-reconciliations/{id}/pay', [FundReconciliationController::class, 'pay']);

        // FOR SHANONO BANK ONLY ENDS HERE

        Route::put('/update-booking/{delivery}', [ExternalDeliveryController::class, 'update']);
        Route::post('/track-delivery', [ExternalDeliveryController::class, 'track']);
        Route::post('/confirm-complete', [ExternalDeliveryController::class, 'externalConfirmDelivery']);
        Route::delete('/cancel/{delivery}', [ExternalDeliveryController::class, 'cancel']);

        Route::post('/payments/initiate', [ExternalPaymentController::class, 'initiate']);
        Route::get('/payments/verify', [ExternalPaymentController::class, 'verify'])->name('payments.verify');
    });

// FOR USERS PAYMENTS STARTS HERE
// Redirect after user finishes on Shanono checkout
Route::get('/payments/callback', [PaymentController::class, 'redirectHandler'])->name('payments.callback');

// Webhook from Shanono (server-to-server)
Route::post('/payments/webhook', [PaymentController::class, 'webhookHandler'])->name('payments.webhook');

Route::post('/payments/verify', [PaymentController::class, 'verify'])->name('payment.verify');

// FOR USERS PAYMENTS ENDS HERE

// FOR USERS AS INVESTORS  PAYMENT STARTS HERE
Route::post('/webhook', [InvestmentPaymentController::class, 'webhookHandler'])->name('investment.webhook');
Route::get('/callback', [InvestmentPaymentController::class, 'redirectHandler'])->name('investment.callback');
Route::post('/investment/verify', [InvestmentPaymentController::class, 'verify'])->name('investment.verify');

// FOR USERS AS INVESTORS  PAYMENT ENDS HERE


Route::middleware('auth:api')->group(function () {
    // API CLIENT STARTS HERE
    Route::get('/view/api-clients', [ApiClientController::class, 'show'])->middleware('permission:view-api-clients');
    // API CLIENT ENDS HERE

    Route::post('/change-password', [AuthController::class, 'changePassword']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/view/user-role', [UserController::class, 'viewUserRoles']);
    Route::get('/user-profile', [AuthController::class, 'profile']);
    Route::post('/update/user-profile', [AuthController::class, 'updateProfile']);

    // PAYOUT/WITHDRAWAL OF FUNDS BY ALL USERS INCLUDING DRIVERS,PARTNERS,INVESTORS,ADMIN,ETC.
    Route::post('/withdrawal/payout', [PayoutController::class, 'requestPayout']);


    //DELIVERY STARTS HERE
    Route::post('/book-delivery', [DeliveryController::class, 'bookDelivery']);
    Route::put('/update-booking/{delivery}', [DeliveryController::class, 'updateBooking']);
    Route::get('/my-deliveries', [DeliveryController::class, 'myDeliveries']);

    Route::get('/deliveries/stats', [DeliveryController::class, 'myDeliveryStats']);
    Route::post('/sender/deliveries/{id}/confirm-completed', [UserController::class, 'confirmAsCompleted']);
    Route::delete('/deliveries/{id}/cancel', [DeliveryController::class, 'cancelDelivery']);
    Route::get('/delivery/details/{delivery_id}', [DeliveryController::class, 'getDeliveryDetails']);
    //DELIVERY ENDS HERE

    //USER REPORT DISPUTE ROUTE STARTS
    Route::post('/report-dispute', [DisputeController::class, 'reportDispute']);

    //USER REPORT DISPUTE ROUTE ENDS HERE

    // PAYMENT HADNLER STARTS HERE
    Route::post('/payments/initiate', [PaymentController::class, 'initiate'])->name('payment.initiate');


    Route::get('/payments/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payments/failed', [PaymentController::class, 'failed'])->name('payment.failed');

    Route::post('/pay-with-wallet', [PaymentController::class, 'payWithWallet']);

    // PAYMENT HADNLER ENDS HERE

    // WALLET TRANSACTIONS STARTS HERE
    Route::post('/wallet/credit', [WalletTransactionController::class, 'credit']);
    Route::post('/wallet/debit', [WalletTransactionController::class, 'debit']);
    Route::get('/user/transactions', [WalletTransactionController::class, 'userTransactions']);
    // WALLET TRANSACTIONS ENDS HERE

    //USER NOTIFICATIONS STARTS HERE
    Route::get('/notifications', [UserController::class, 'myNotifications']);
    Route::post('/rate/drivers', [UserController::class, 'rateDriver']);
    //USER NOTIFICATIONS ENDS HERE

    //DRIVER APPLICATION STARTS HERE
    Route::post('/driver/apply', [DriverController::class, 'driverApplicationForm']);
    Route::post('/bank/verify', [DriverController::class, 'verifyBankAccount']);
    Route::get('/banks', [DriverController::class, 'listBanks']);
    Route::get('/banks-protected', [DriverController::class, 'protectedBanks']);

    Route::get('/driver/earnings', DriverController::class)->middleware('permission:driver-earnings');
    //DRIVER APPLICATION ENDS HERE

    //PARTNER APPLICATION STARTS HERE
    Route::post('/partner/apply', [PartnerController::class, 'partnerApplicationForm']);
    //PARTNER APPLICATION ENDS HERE

    //INVESTOR ROUTE STARTS HERE
    Route::post('/investor/apply', [InvestorController::class, 'investorApplicationForm']);

    Route::post('/investment/initiate', [InvestmentPaymentController::class, 'initiate'])->name('investment.initiate');


    Route::get('/investment/success', [InvestmentPaymentController::class, 'success'])->name('investment.success');
    Route::get('/investment/failed', [InvestmentPaymentController::class, 'failed'])->name('investment.failed');

    //INVESTOR ROUTE ENDS HERE

    // BYPASS STARTS HERE
    Route::post('/create-roles', [RolePermissionController::class, 'createRoleWithPermissions']);
    Route::post('/assign-role', [RolePermissionController::class, 'assignRole']);
    Route::post('/create-permissions', [RolePermissionController::class, 'createOrUpdatePermissions']);
    Route::post('/{userId}/assign-all-permissions', [RolePermissionController::class, 'assignAllPermissionsToAdmin']);
    // BYPASS ENDS HERE

    //NOTIFICATIONS STARTS HERE
    Route::get('/user/notifications', [NotificationController::class, 'userNotifications']);
    //NOTIFICATIONS ENDS HERE


    // ADMIN ROUTES STARTS HERE///////////////////////////////////////////////////////////////////////////////////////////////////
    // BANK FUNDS RECONCILIATION EXTERNAL USERS
    Route::get('/debt/by-shanono', [FundReconciliationController::class, 'index'])->middleware('permission:debt-owed-by-shanono');
    Route::get('/view/fund-reconciliations', [FundReconciliationController::class, 'viewAllFunds'])->middleware('permission:view-all-funds-reconciliation');
    Route::post('/fund-reconciliations/{id}/receive', [FundReconciliationController::class, 'receive'])->middleware('permission:receive-pay-from-shanono');
    Route::post('/admin/block/api-client', [ExternalDeliveryController::class, 'block'])
        ->middleware(['permission:block-external-users']);
    // USER MANAGEMENT
    Route::post('/admin/create-user', [AuthController::class, 'adminCreateUser'])
        ->middleware('permission:create-user');
    Route::delete('/admin/delete-user/{userId}', [AuthController::class, 'adminDeleteUser'])
        ->middleware('permission:delete-users');

    //PAYOUTS
    Route::get('/view/payouts', [PayoutController::class, 'index'])->middleware('permission:view-payouts');


    // ADMIN ON DELIVERY
    Route::post('/admin/book-delivery', [DeliveryController::class, 'adminBookDelivery'])
        ->middleware('permission:book-delivery');
    Route::put('/admin/update-booking/{delivery}', [DeliveryController::class, 'adminUpdateBooking'])
        ->middleware('permission:update-booking');
    Route::get('/admin/view-all-deliveries', [DeliveryController::class, 'adminGetAllDeliveries'])
        ->middleware('permission:view-all-deliveries');
    Route::post('/admin/track-delivery', [DeliveryController::class, 'adminTrackDeliveryByTrackingNumber'])
        ->middleware('permission:track-delivery');
    Route::post('/admin/assign-delivery-to-driver', [DeliveryController::class, 'adminAssignDeliveryToDriver'])
        ->middleware('permission:assign-delivery');
    Route::post('/admin/mark-shanono-delivery-completed', [DeliveryController::class, 'adminMarkDeliveriesCompleted'])
        ->middleware('permission:mark-shanono-delivery-completed');
    Route::get('/admin/view-delivery-assignment-logs', [DeliveryController::class, 'viewDeliveryAssignmentLogs'])
        ->middleware('permission:view-delivery-assignment-logs');


    // COMMISSIONS
    Route::post('/admin/create-commission', [CommissionSettingController::class, 'updateCommissionSettings'])
        ->middleware('permission:update-commission');

    Route::get('/admin/list-of-commissions', [CommissionSettingController::class, 'listCommissions'])
        ->middleware('permission:list-of-commissions');

    // ROLES AND PERMISSIONS
    Route::post('/admin/create-roles', [RolePermissionController::class, 'adminCreateRoleWithPermissions'])
        ->middleware('permission:create-role');
    Route::get('/view/all-roles-and-permissions', [RolePermissionController::class, 'getAllRolesAndPermissions'])
        ->middleware('permission:view-roles');
    Route::post('/admin/assign-role', [RolePermissionController::class, 'adminAssignRole'])
        ->middleware('permission:assign-role');
    Route::get('/view/user-role-permissions', [RolePermissionController::class, 'getUserRoleAndPermissions'])
        ->middleware('permission:view-user-roles');
    Route::get('/view/all-users', [RolePermissionController::class, 'getAllUsersWithRolesAndPermissions'])
        ->middleware('permission:view-users');
    Route::post('/assign-permissions-to-role', [RolePermissionController::class, 'assignPermissionsToRole'])
        ->middleware('permission:assign-permissions');
    Route::post('/add-permissions-to-role', [RolePermissionController::class, 'addPermissionsToRole'])
        ->middleware('permission:add-permissions');
    Route::post('/remove-permissions-from-role', [RolePermissionController::class, 'removePermissionsFromRole'])
        ->middleware('permission:remove-permissions');
    Route::put('/admin/edit-role', [RolePermissionController::class, 'adminEditRoleWithPermissions'])
        ->middleware('permission:edit-role');
    Route::post('/admin/create-permissions', [RolePermissionController::class, 'adminCreateOrUpdatePermissions'])
        ->middleware('permission:create-permissions');

    // Route::post('/admin/{userId}/assign-all-permissions', [RolePermissionController::class, 'adminAssignAllPermissionsToAdmin'])
    // ->middleware('permission:assign-all-permissions');


    // TRANSPORT PRICING
    Route::post('/admin/transport-pricing', [TransportPricingController::class, 'updateModePricing'])
        ->middleware('permission:update-transport-pricing');
    Route::get('/admin/transport-pricing', [TransportPricingController::class, 'index'])
        ->middleware('permission:view-transport-pricing');
    Route::delete('/admin/transport-pricing/{transportPricing}', [TransportPricingController::class, 'destroy'])
        ->middleware('permission:delete-transport-pricing');

    // WALLET TRANSACTIONS - BULK
    Route::post('/wallet/bulk-credit', [WalletTransactionController::class, 'bulkCredit'])
        ->middleware('permission:bulk-credit');
    Route::post('/wallet/bulk-debit', [WalletTransactionController::class, 'bulkDebit'])
        ->middleware('permission:bulk-debit');

    // WALLET TRANSACTIONS - SINGLE
    Route::post('/admin-credit-user-walet', [WalletTransactionController::class, 'adminCredit'])
        ->middleware('permission:credit-wallet');
    Route::post('/admin-debit-user-wallet', [WalletTransactionController::class, 'adminDebit'])
        ->middleware('permission:debit-wallet');

    // DRIVERS
    Route::get('/admin/view-list-of-drivers', [DriverController::class, 'adminViewListDrivers'])
        ->middleware('permission:view-drivers');
    Route::post('/admin/driver-application', [DriverController::class, 'applyAsDriverByAdmin'])
        ->middleware('permission:create-driver');
    Route::post('/admin/driver/decision', [DriverController::class, 'adminApproveOrRejectDriver'])
        ->middleware('permission:approve-driver');
    Route::get('/admin/view-approved-drivers', [DriverController::class, 'approvedDrivers'])
        ->middleware('permission:view-approved-drivers');
    Route::get('/admin/view-applied-drivers', [DriverController::class, 'appliedDrivers'])
        ->middleware('permission:view-applied-drivers');
    Route::get('/admin/total-number-drivers', [DriverController::class, 'driverCount'])
        ->middleware('permission:view-driver-count');

    Route::get('/platform/partner/drivers', [DriverController::class, 'getDriversByCategory'])
        ->middleware('permission:view-platform-and-partner-drivers');

    Route::get('/view/driver-ratings', [DriverController::class, 'getDriverRatings'])
        ->middleware('permission:view-drivers-ratings');

    // TRANSPORT MODES
    Route::post('/admin/store-transport-mode', [TransportModeController::class, 'adminStoreTransportMode'])
        ->middleware('permission:create-transport-mode');
    Route::delete('/admin/delete-transport-mode/{id}', [TransportModeController::class, 'adminDeleteTransportMode'])
        ->middleware('permission:delete-transport-mode');
    Route::get('/admin/view-list-of-transport-mode', [TransportModeController::class, 'adminViewListTransportMode'])
        ->middleware('permission:view-transport-mode');
    Route::post('/admin/assign-driver-to-transport-mode', [TransportModeController::class, 'adminAssignDriverToTransportMode'])
        ->middleware('permission:assign-driver-to-mode');
    Route::post('/admin/unassign-driver-from-transport-mode', [TransportModeController::class, 'adminUnassignDriverFromTransportMode'])
        ->middleware('permission:unassign-driver-from-mode');
    Route::get('/admin/total-number-transport-mode', [TransportModeController::class, 'transportModeCount'])
        ->middleware('permission:view-transport-mode-count');

    // PARTNERS
    Route::get('/admin/view-list-of-partners', [PartnerController::class, 'index'])
        ->middleware('permission:view-partners');
    Route::get('/admin/view-approved-partners', [PartnerController::class, 'approvedPartners'])
        ->middleware('permission:view-approved-partners');
    Route::get('/admin/view-applied-partners', [PartnerController::class, 'appliedPartners'])
        ->middleware('permission:view-applied-partners');
    Route::get('/admin/total-number-partners', [PartnerController::class, 'count'])
        ->middleware('permission:view-partner-count');
    Route::post('/admin/review-partner-application', [PartnerController::class, 'reviewPartnerApplication'])
        ->middleware('permission:review-partner');
    Route::post('/admin/fleet-applications-decision', [PartnerController::class, 'approveFleetApplication'])
        ->middleware('permission:approve-fleet');

    // INVESTORS
    Route::post('/admin/investor-decide', [InvestorController::class, 'decideInvestorApplication'])
        ->middleware('permission:decide-investor');
    Route::get('/admin/view-list-of-investors', [InvestorController::class, 'index'])
        ->middleware('permission:view-investors');
    Route::get('/admin/view-approved-investors', [InvestorController::class, 'approvedInvestors'])
        ->middleware('permission:view-approved-investors');
    Route::get('/admin/view-applied-investors', [InvestorController::class, 'appliedInvestors'])
        ->middleware('permission:view-applied-investors');
    Route::get('/admin/total-number-investors', [InvestorController::class, 'investorCount'])
        ->middleware('permission:view-investor-count');

    // INVESTMENT PLANS
    Route::post('/create/investment-plans', [InvestorController::class, 'storeInvestmentPlans'])->middleware('permission:store-investment-plan');
    Route::put('/update/investment-plans/{id}', [InvestorController::class, 'updateInvestmentPlans'])->middleware('permission:update-investment-plan');
    Route::delete('/delete/investment-plans/{id}', [InvestorController::class, 'destroyInvestmentPlans'])->middleware('permission:destroy-investment-plan');
    Route::get('/view/investment-plans', [InvestorController::class, 'viewInvestmentPlans'])->middleware('permission:view-investment-plan');

    // NOTIFICATIONS
    Route::get('/admin/notifications', [NotificationController::class, 'adminNotifications'])
        ->middleware('permission:view-notifications');

    // PAYMENTS
    Route::get('/admin/view-payment-summary', [PaymentController::class, 'getPaymentSummary'])
        ->middleware('permission:view-payment-summary');

    // DISPUTES
    Route::put('/admin/resolve-disputes/{dispute_id}', [DisputeController::class, 'updateStatus'])
        ->middleware('permission:resolve-dispute');

    Route::get('/admin/view-all-disputes', [DisputeController::class, 'viewDisputes'])
        ->middleware('permission:view-disputes');

    // ADMIN ROUTES ENDS HERE////////////////////////////////////////////////////////////////////////////////////////////////


    // DRIVER ROUTE STATRTS HERE
    Route::get('/driver/assigned-deliveries', [DriverController::class, 'assignedDeliveries'])
        ->middleware('permission:view-assigned-deliveries');

    Route::get('/driver/delivery-counts', [DriverController::class, 'deliveryCounts'])
        ->middleware('permission:driver-deliveries-count');

    Route::post('/driver/deliveries/accept/{id}', [DriverController::class, 'acceptDelivery'])
        ->middleware('permission:accept-delivery');

    Route::post('/driver/location/update', [DriverLocationController::class, 'update']);

    Route::post('/show/driver-direction', [DriverController::class, 'showDirections']);


    Route::post('/driver/deliveries/{id}/mark-delivered', [DriverController::class, 'markAsDelivered'])
        ->middleware('permission:mark-delivered');
    // DRIVER ROUTES ENDS HERE

    // PARTNER ROUTE STARTS HERE
    Route::post('/partner/add-fleet', [PartnerController::class, 'addFleetMember'])
        ->middleware('permission:add-fleet');

    Route::get('/partner/view-deliveries', [PartnerController::class, 'partnerDeliveries'])
        ->middleware('permission:view-partner-deliveries');

    Route::get('/partner/view-drivers', [PartnerController::class, 'getPartnerDrivers'])
        ->middleware('permission:view-partner-drivers');

    Route::get('/partner/view-transport-modes', [PartnerController::class, 'getPartnerTransportModes'])
        ->middleware('permission:view-partner-transport-modes');

    Route::get('/partner/earnings', [PartnerController::class, 'partnerEarnings'])
        ->middleware('permission:view-partner-earnings');

    // PARTNER ROUTE ENDS HERE

    // INVESTOR ROUTE STARTSS HERE
    Route::get('/investor/earnings', [InvestorController::class, 'investorEarnings'])
        ->middleware('permission:view-investor-earnings');

    // INVESTOR ROUTE ENDS HERE



    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
