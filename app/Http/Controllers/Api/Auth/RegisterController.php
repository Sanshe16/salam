<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use App\Http\Traits\OtpTrait;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use App\Http\Support\ExceptionFormat;
use App\Notifications\RegistrationOTPEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Requests\AuthRequests\StoreUserRequest;


class RegisterController extends ApiBaseController
{
    use OtpTrait;

    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    public function register(StoreUserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'username' => $validated['username'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'dob' => $validated['dob'] ?? null,
            'gender' => $validated['gender'] ?? null,
        ]);

        //Check if email verification is enabled
        if ($user instanceof MustVerifyEmail)
        {
            try
            {
                $user->notify(new RegistrationOTPEmail($this->saveOtp($user)));
            }
            catch(\Exception $e)
            {
                ExceptionFormat::log($e);
                return $this->serverErrorResponse([], $e->getMessage() ?? __('SMTP ERROR'));
            }

            return $this->successResponse(
                [
                    'user' => new UserResource($user),
                ],
                trans('messages.USER_REGISTER_SUCCESS') . '. ' .  __('Before proceeding, please check your email for OTP'),
            );
        }

        return $this->successResponse(
            [
                'user' => new UserResource($user),
            ],
            trans('messages.USER_REGISTER_SUCCESS'),
        );
    }
}
