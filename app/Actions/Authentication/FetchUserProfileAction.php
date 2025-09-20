<?php
namespace App\Actions\Authentication;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class FetchUserProfileAction
{
    public static function execute(): array
    {
        /** @var User $user */
        $user = Auth::user();
        $user->load('wallet');

        if ($user->image) {
            $user->image_url = asset($user->image); 
        }

        return [
            'user' => $user,
        ];
    }
}
