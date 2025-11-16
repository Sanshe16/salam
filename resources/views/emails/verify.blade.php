@component('mail::message')
# Hello {{ $user->name }}

Please verify your email address by entering your OTP code.

**OTP Code:** {{ $otp }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent
