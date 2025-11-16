<?php

namespace App\Http\Controllers\Api\Auth;

use Exception;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Traits\OtpTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password;
use App\Notifications\ForgotPasswordOTPEmail;
use App\Http\Controllers\Api\ApiBaseController;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends ApiBaseController
{
    use OtpTrait;

    function forgotPassword(Request $request): JsonResponse
    {
        $this->validateForgotPassword($request);

        $user = User::where('email', $request->email)->first();

        // $this->checkOtpAttempts($user);

        $user->notify(new ForgotPasswordOTPEmail($this->saveOtp($user, 'forgot_password')));

        return $this->successResponse([], trans('messages.OTP_SENT_SUCCESS'));
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string',
            'password' => ['required', 'confirmed'],
        ]);

        $user = User::where('email', $request->email)->first();

        try {
            if($user->otp_type != 'forgot_password') {
                throw new Exception('You are not authorized to perform this action.');
            }

            $this->checkOtpAttempts($user);

            if($user->otp != $request->otp)
            {
                $this->incrementOtpAttempt($user);
                return $this->badRequestResponse([], trans('messages.PIN_INCORRECT'));
            }

            $user->password = bcrypt($request->password);
            $user->setRememberToken(Str::random(60));
            $user->save();

            $this->resetOtp($user);
            $this->resetOtpAttempts($user);
            $this->resetOtpResendAttempts($user);

            return $this->successResponse([], trans('messages.USER_PASSWORD_RESET_SUCCESS'));
        } catch (Exception $e) {
            return $this->errorResponse([], $e->getMessage());
        }
    }

    private function validateForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);
    }
}
