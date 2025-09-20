<?php

namespace App\Actions\RolesAndPermissions;

use App\Models\User;

class GetAllUsersWithRolesPermissionsAndWalletAction
{
    public function execute(int $perPage = 10)
    {
        $users = User::with('wallet')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $users->getCollection()->transform(function ($user) {
            return [
                'id'          => $user->id,
                'name'        => $user->name,
                'email'       => $user->email,
                'phone'       => $user->phone,
                'whatsapp_number'       => $user->whatsapp_number,
                'roles'       => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name'),
                'wallet'      => $user->wallet ? [
                    'account_number'     => $user->wallet->account_number,
                    'available_balance'  => $user->wallet->available_balance,
                    'total_balance'      => $user->wallet->total_balance,
                    'currency'           => $user->wallet->currency,
                    'is_virtual_account' => $user->wallet->is_virtual_account,
                    'provider'           => $user->wallet->provider,
                ] : null,
            ];
        });

        return $users; 
    }
}
