<?php

return [
    //Response Messages
    'EXCEPTION_NOT_AUTHORIZED' => 'You are not authorized to perform this action',
    'EXCEPTION_HTTP_RESPONSE' => 'An error occurred while processing your request. Please try again later',
    'EXCEPTION_NOT_AUTHENTICATED' => 'You are not authenticated. Please log in to access this resource',
    'EXCEPTION_BAD_HTTP' => 'The server cannot process the request due to a client error',
    'EXCEPTION_VALIDATION' => 'Input validation failed. Please check your input and try again',
    'EXCEPTION_NOT_FOUND' => 'The requested resource was not found',
    'EXCEPTION_BAD_METHOD' => 'The server encountered an unexpected condition that prevented it from fulfilling the request',
    'EXCEPTION_REQUEST_LIMIT' => 'You have exceeded the maximum number of allowed requests. Please wait and try again later',
    'EXCEPTION_SPATIE_PERMISSION' => 'Access to the requested resource is unauthorized. Please ensure you have the necessary permissions to access this resource',
    'EXCEPTION_INVALID_ROLE' => 'The server encountered an unexpected condition while processing the request due to an invalid role. Please contact the server administrator for further assistance',
    'EXCEPTION_UNAUTHORIZED_ROLE' => 'Access to this resource is restricted to users with :attribue privileges',
    'EXCEPTION_UNAUTHORIZED_GATE' => 'You are not authorized to access :attribue resource',
    'EXCEPTION_UNAUTHORIZED_ACTION' => 'You are not authorized to perform this action',
    'EXCEPTION_UNAUTHORIZED_RESOURCE' => 'You are not authorized to access this resource',

    //Auth
    'CREDENTIALS_INVALID' => 'Invalid credentials provided',
    'USER_LOGIN_SUCCESS' => 'User login successful',
    'USER_REGISTER_SUCCESS' => 'User registration successful',
    'USER_LOGOUT_SUCCESS' => 'User logout successful',
    'USER_PASSWORD_RESET_SUCCESS' => 'Your password has been reset successfully',
    'PIN_INCORRECT' => 'Entered OTP is incorrect. Please try again',
    'PASSWORD_RESET_REQUEST_EXCEPTION' => 'Password reset request not found. Please request a password reset before entering OTP.',
    'USER_NOT_FOUND_WITH_EMAIL' => 'User not found with email: :attribute',
    'OTP_SENT_SUCCESS' => 'OTP sent successfully',
];
