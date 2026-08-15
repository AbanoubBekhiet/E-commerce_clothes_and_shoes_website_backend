<x-mail::message>
# Verify Your Email Address

Thank you for registering! Please verify your email address by using the verification code below.

Your verification code is:
<x-mail::panel>
**{{ $otp }}**
</x-mail::panel>

This code is valid for 24 hours.

If you did not create an account, no further action is required.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
