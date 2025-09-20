<?php

namespace App\Actions\Authentication;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\DTOs\Authentication\LoginDTO;
use App\Events\Authentication\UserLoggedInEvent;

class LoginUserAction
{
    public static function execute(LoginDTO $dto): array
    {
        $user = User::where('email', $dto->identifier)
            ->orWhere('phone', $dto->identifier)
            ->orWhere('whatsapp_number', $dto->identifier)
            ->first();

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw new \Exception('Invalid credentials.', 401);
        }

        $token = $user->createToken('API Token')->accessToken;

        event(new UserLoggedInEvent($user));

        $role = $user->getRoleNames()->first();
        return [
            'user'  => $user,
            'role'  => $role,
            'token' => $token,
        ];
    }
}
