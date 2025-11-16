<?php

namespace App\Http\Traits;

use Exception;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

trait OtpTrait
{
    protected $otp_max_attempts = 5;
    protected $otp_max_attempts_lock_duration = 60; // in minutes
    protected $otp_max_resend_attempts = 3;
    protected $otp_max_resend_attempts_lock_duration = 60; // in minutes

    public function generateOtp()
    {
        return generateKey(6, 6, false, false);
    }

    public function saveOtp($user, $otp_type = 'registration')
    {
        $otp = $this->generateOtp();

        $user->otp = $otp;
        $user->otp_type = $otp_type;

        if(in_array($otp_type, ['registration_resend']))
        {
            $user->otp_resend_sent_at = now();
        }
        else
        {
            $user->otp_sent_at = now();
        }
        $user->save();

        return $otp;
    }

    public function checkOtpAttempts( $user )
    {
        if($user->otp_attempts < $this->otp_max_attempts)
        {
            return true;
        }

        $duration = ceil(now()->diffInMinutes(Carbon::parse($user->otp_sent_at)));

        if(abs($duration) >= $this->otp_max_attempts_lock_duration)
        {
            $this->resetOtpAttempts($user);

            return true;
        }

        throw ValidationException::withMessages([
            'otp' => ['OTP attempt limit exceeded, please try again in ' . ($this->otp_max_attempts_lock_duration + $duration) . ' minute(s)'],
        ]);
    }

    public function checkOtpResendAttempts( $user )
    {
        if($user->otp_resend_attempts < $this->otp_max_resend_attempts)
        {
            return true;
        }

        $duration = ceil(now()->diffInMinutes(Carbon::parse($user->otp_resend_sent_at)));

        if(abs($duration) >= $this->otp_max_resend_attempts_lock_duration)
        {
            $this->resetOtpResendAttempts($user);

            return true;
        }

        throw ValidationException::withMessages([
            'otp_resend' => [
                'OTP resend limit exceeded, please try again in ' . ($this->otp_max_resend_attempts_lock_duration + $duration) . ' minute(s)',
                $this->otp_max_resend_attempts_lock_duration + $duration,
            ],
        ]);
    }

    public function resetOtp( $user )
    {
        $user->otp = null;
        $user->otp_type = null;
        $user->otp_sent_at = null;
        $user->save();
    }

    public function resetOtpAttempts( $user )
    {
        $user->otp_attempts = 0;
        $user->otp_sent_at = null;
        $user->save();
    }

    public function resetOtpResendAttempts( $user )
    {
        $user->otp_resend_attempts = 0;
        $user->otp_resend_sent_at = null;
        $user->save();
    }

    public function incrementOtpAttempt( $user )
    {
        $user->otp_attempts = $user->otp_attempts + 1;
        $user->save();
    }

    public function incrementOtpResendAttempt( $user )
    {
        $user->otp_resend_attempts = $user->otp_resend_attempts + 1;
        $user->save();
    }
}
