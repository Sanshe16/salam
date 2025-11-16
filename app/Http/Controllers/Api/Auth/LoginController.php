<?php

namespace App\Http\Controllers\Api\Auth;

use Carbon\Carbon;
use App\Models\User;
use App\Http\Traits\OtpTrait;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Support\ExceptionFormat;
use App\Notifications\RegistrationOTPEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Requests\AuthRequests\LoginRequest;
use App\Http\Resources\Backend\CategoryResource;
use App\Http\Resources\Backend\CategoryCollection;

class LoginController extends ApiBaseController
{
    use OtpTrait;

    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    public function login(LoginRequest $request): JsonResponse
    {
        $request = $request->only('email', 'password');
        $user = User::where('email', $request['email'])->first();

        if (!$user || !Hash::check($request['password'], $user->password))
        {
            return $this->badRequestResponse([], trans('messages.CREDENTIALS_INVALID'));
        }

        if ($user instanceof MustVerifyEmail && blank($user->email_verified_at))
        {
            $otp_attempt_limit = true;

            try {
                $this->checkOtpAttempts($user);
            } catch (\Throwable $th) {
                $otp_attempt_limit = false;
            }

            try
            {
                if($otp_attempt_limit)
                {
                    $user->notify(new RegistrationOTPEmail($this->saveOtp($user)));
                }
            }
            catch(\Exception $e)
            {
                ExceptionFormat::log($e);
                return $this->serverErrorResponse([], $e->getMessage() ?? __('SMTP ERROR'));
            }

            return $this->forbiddenResponse(['account_status' => 'inactive'], __('Your email address is not verified') . '. ' . __('An OTP has been sent to your email address'));
        }

        if (!Auth::attempt($request))
        {
            return $this->badRequestResponse([], trans('messages.CREDENTIALS_INVALID'));
        }


        // Generate token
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

    public function logout(): JsonResponse
    {
        auth()->guard('web')->logout();

        return $this->successResponse([], trans('messages.USER_LOGOUT_SUCCESS'));
    }
}
