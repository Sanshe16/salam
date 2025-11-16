<?php

namespace App\Http\Controllers\Api\Auth;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Traits\OtpTrait;
use App\Http\Resources\UserResource;
use App\Http\Support\ExceptionFormat;
use App\Notifications\RegistrationOTPEmail;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Requests\AuthRequests\VerifyOtpRequest;

class VerificationController extends ApiBaseController
{
    use OtpTrait;

    public function verifyOtp(VerifyOtpRequest $request)
    {
        $user = User::query()
            ->where('email', $request->email)
            ->firstOrFail();

        if($user->account_status == User::STATUS_ACTIVE)
        {
            return $this->badRequestResponse([], __('Your account is already active, please login to continue'));
        }

        $this->checkOtpAttempts($user);

        if($user->otp != $request->otp)
        {
            $this->incrementOtpAttempt($user);
            return $this->badRequestResponse([], trans('messages.PIN_INCORRECT'));
        }

        $this->activateAccount($user);

        $token_result = $user->createToken('Salam Access Token');

        return $this->successResponse(
            [
                'user'        => new UserResource($user),
                'access_token'       => [
                    'type' => 'Bearer',
                    'token' => $token_result->plainTextToken,
                    'expires_at'   => !blank($token_result->accessToken->expires_at) ? Carbon::parse(
                        $token_result->accessToken->expires_at
                    )->toIso8601String() : null,
                ],
            ],
            trans('messages.USER_LOGIN_SUCCESS'),
        );
    }

    public function resendOtp(Request $request)
    {
        $user = User::query()
            ->where('email', $request->email)
            ->firstOrFail();

        $this->checkOtpResendAttempts($user);

        try
        {
            $user->notify(new RegistrationOTPEmail($this->saveOtp($user, 'registration_resend')));
            $this->incrementOtpResendAttempt($user);

            return $this->successResponse([], trans('messages.OTP_SENT_SUCCESS'));
        }
        catch(\Exception $e)
        {
            ExceptionFormat::log($e);
            return $this->serverErrorResponse([], $e->getMessage() ?? __('SMTP ERROR'));
        }
    }

    private function activateAccount($user)
    {
        $this->resetOtp($user);
        $this->resetOtpAttempts($user);
        $this->resetOtpResendAttempts($user);
        $user->account_status = User::STATUS_ACTIVE;
        $user->email_verified_at = now();
        $user->save();
    }
}
