<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Support\ExceptionFormat;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request) : JsonResponse
    {
        $this->validateEmail($request);

        if ($user = User::where('email', $request->email)->first())
        {
            $pin = generateKey(6, 6, false, false);

            try
            {
                if (DB::table('password_reset_tokens')->where('email', $user->email)->exists())
                {
                    DB::table('password_reset_tokens')->where('email', $user->email)->delete();
                }

                DB::table('password_reset_tokens')->insert([
                    'email' => $user->email,
                    'token' => $pin,
                    'created_at' => now(),
                ]);

                //SEND EMAIL HERE


            }
            catch (Exception $e)
            {
                Log::error(ExceptionFormat::log($e));
                throw new Exception($e->getMessage(), isValidHttpStatus((int)$e->getCode()) ? (int)$e->getCode() : 500);
            }

            return $this->successResponse(['pin' => $pin], __('Password reset link has been sent to your email address'));
        }
        else
        {
            throw new Exception(__('messages.USER_NOT_FOUND_WITH_EMAIL', ['attribute' => $request->email]), 404);
        }
    }
}
