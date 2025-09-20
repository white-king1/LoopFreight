<?php

namespace App\Http\Controllers\Api;


use Throwable;
use App\Models\User;
use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use App\Services\TwilioService;
use App\Services\TextNgSmsService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\DTOs\Authentication\LoginDTO;
use App\DTOs\Authentication\ResendOtpDTO;
use App\DTOs\Authentication\VerifyOtpDTO;
use Illuminate\Support\Facades\Validator;
use App\DTOs\Authentication\DeleteUserDTO;
use App\DTOs\Authentication\RegisterUserDTO;
use App\DTOs\Authentication\ResetPasswordDTO;
use App\DTOs\Authentication\UpdateProfileDTO;
use App\DTOs\Authentication\ChangePasswordDTO;
use App\DTOs\Authentication\ForgotPasswordDTO;
use App\Actions\Authentication\LoginUserAction;
use App\Actions\Authentication\VerifyOtpAction;
use App\Actions\Authentication\DeleteUserAction;
use App\Actions\Authentication\RegisterUserAction;
use App\Actions\Authentication\ResetPasswordAction;
use App\Actions\Authentication\ChangePasswordAction;
use App\Actions\Authentication\FetchUserProfileAction;
use App\Actions\Authentication\UpdateUserProfileAction;
use App\Actions\Authentication\ResendVerificationOtpAction;
use App\Actions\Authentication\SendForgotPasswordOtpAction;

class AuthController extends Controller
{

    protected RegisterUserAction $registerUserAction;

    public function __construct(RegisterUserAction $registerUserAction)
    {
        $this->registerUserAction = $registerUserAction;
    }

    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'            => 'required|string|max:255',
                'email'           => 'nullable|email|unique:users,email',
                'phone'           => 'nullable|string|unique:users,phone',
                'whatsapp_number' => 'nullable|string|unique:users,whatsapp_number',
                'password'        => 'required|string|min:6',
            ]);

            if (!$request->email && !$request->phone && !$request->whatsapp_number) {
                return failureResponse(
                    ['contact' => ['Either email, phone number or WhatsApp number is required']],
                    422,
                    'validation_error'
                );
            }

            if ($validator->fails()) {
                return failureResponse($validator->errors()->toArray(), 422, 'validation_error');
            }

            $dto = RegisterUserDTO::fromRequest($request);

            $data = $this->registerUserAction->execute($dto);


            return successResponse("Verification code sent. Please verify to complete registration.", [
                'reference' => $data['reference'],
            ]);
        } catch (\Throwable $th) {
            return failureResponse("Failed to register user", 500, 'server_error', $th);
        }
    }

    public function adminCreateUser(Request $request)
    {
        try {
            /** @var \App\Models\User $user */
            $admin = Auth::user();

            if (!$admin) {
                return failureResponse('Unauthorized. Please log in.', 401, 'unauthorized');
            }

            if (!$admin->hasRole('admin')) {
                return failureResponse('Forbidden. Only admins can perform this action.', 403, 'forbidden');
            }

            $validator = Validator::make($request->all(), [
                'name'            => 'required|string|max:255',
                'email'           => 'nullable|email|unique:users,email',
                'phone'           => 'nullable|string|unique:users,phone',
                'whatsapp_number' => 'nullable|string|unique:users,whatsapp_number',
                'password'        => 'required|string|min:6',
            ]);

            if (
                !$request->email &&
                !$request->phone &&
                !$request->whatsapp_number
            ) {
                return failureResponse(
                    ['contact' => ['Either email, phone number or WhatsApp number is required']],
                    422,
                    'validation_error'
                );
            }

            if ($validator->fails()) {
                return failureResponse($validator->errors()->toArray(), 422, 'validation_error');
            }

            $dto = RegisterUserDTO::fromRequest($request);
            $data = $this->registerUserAction->execute($dto);

            return successResponse("Verification code sent. User must verify OTP to complete registration.", [
                'reference' => $data['reference'],
            ]);
        } catch (\Throwable $th) {
            return failureResponse("Failed to create user", 500, 'server_error', $th);
        }
    }

    public function adminDeleteUser(Request $request, $userId, DeleteUserAction $action)
    {
        try {
            $dto = new DeleteUserDTO(
                adminId: (string) Auth::id(),
                userId: (string) $userId
            );

            $action->execute($dto);

            return successResponse('User deleted successfully.');
        } catch (\Throwable $th) {
            return failureResponse("Failed to delete user", 500, 'server_error', $th);
        }
    }

    public function resendVerificationOtp(Request $request)
    {
        try {
            $dto = ResendOtpDTO::fromRequest($request);
            $data = ResendVerificationOtpAction::execute($dto);

            return successResponse("Verification OTP resent to {$data['channel']}.", $data);
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 500, 'resend_otp_error');
        } catch (\Throwable $th) {
            return failureResponse("Failed to resend OTP", 500, 'server_error', $th);
        }
    }

    public function verifyOtp(Request $request)
    {
        try {
            $dto = VerifyOtpDTO::fromRequest($request);
            $result = app(VerifyOtpAction::class)->execute($dto);

            return successResponse("OTP verified successfully", [
                'user'   => $result['user'],
                'wallet' => $result['wallet'],
            ]);
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 400, 'otp_verification_failed');
        } catch (\Throwable $th) {
            return failureResponse("Unexpected error occurred", 500, 'server_error', $th);
        }
    }


    public function login(Request $request)
    {
        try {
            $dto = LoginDTO::fromRequest($request);
            $data = LoginUserAction::execute($dto);

            return successResponse('Login successful', $data);
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 401, 'unauthorized');
        } catch (Throwable $th) {
            return failureResponse('Something went wrong during login.', 500, 'server_error', $th);
        }
    }

    public function logout(Request $request)
    {
        try {
            $user = $request->user();

            if ($user && $user->token()) {
                $user->token()->revoke();
            }

            return successResponse('Logout successful.');
        } catch (\Exception $e) {
            return failureResponse('Failed to logout user.', 500);
        }
    }

    public function profile()
    {
        try {
            $data = FetchUserProfileAction::execute();
            return successResponse("User profile fetched successfully", $data);
        } catch (Throwable $th) {
            return failureResponse("Failed to fetch user profile", 500, 'profile_fetch_error', $th);
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            /** @var \App\Models\User $user */
            $user = $request->user();

            $dto = UpdateProfileDTO::fromRequest($request);
            $data = UpdateUserProfileAction::execute($dto, $user);

            return successResponse('Profile updated successfully', $data);
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 400, 'profile_update_failed');
        } catch (Throwable $th) {
            return failureResponse('Unexpected error while updating profile.', 500, 'server_error', $th);
        }
    }

    protected function sendOtp(string $identifier)
    {
        $otp = rand(100000, 999999);
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->otp_code = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        $message = "{$otp}";

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            Mail::to($identifier)->send(new SendOtpMail($user, $otp));
        } elseif (preg_match('/^234\d{10}$/', $identifier)) {
            (new TextNgSmsService())->sendSms($identifier, $message);
        } elseif (preg_match('/^\+234\d{10}$/', $identifier)) {
            (new TwilioService())->sendWhatsAppMessage($identifier, $message);
        } else {
            logger()->warning("Unsupported identifier format for OTP: {$identifier}");
        }
    }

    public function showById($userId)
    {
        $user = User::with('wallet')->findOrFail($userId);
        return successResponse('User profile retrieved.', ['user' => $user]);
    }

    public function forgotPassword(Request $request)
    {
        try {
            $dto = ForgotPasswordDTO::fromRequest($request);
            $data = SendForgotPasswordOtpAction::execute($dto);

            return successResponse("OTP sent successfully to {$data['channel']}.", [
                'otp' => $data['otp'],
            ]);
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 400, 'forgot_password_failed');
        } catch (Throwable $th) {
            return failureResponse("Failed to send OTP.", 500, 'otp_error', $th);
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $dto = ResetPasswordDTO::fromRequest($request);
            ResetPasswordAction::execute($dto);

            return successResponse("Password has been reset successfully.");
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 400, 'reset_password_error');
        } catch (Throwable $th) {
            return failureResponse("Unexpected error occurred", 500, 'server_error', $th);
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $dto = ChangePasswordDTO::fromRequest($request);
            ChangePasswordAction::execute($dto);

            return successResponse("Password changed successfully.");
        } catch (\Exception $e) {
            return failureResponse($e->getMessage(), $e->getCode() ?: 400, 'password_change_failed');
        } catch (Throwable $th) {
            return failureResponse("Unexpected error occurred", 500, 'server_error', $th);
        }
    }
}
