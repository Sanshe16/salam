<?php

namespace App\Exceptions\Traits;

use BadMethodCallException;
use Illuminate\Support\Facades\App;
use Illuminate\Database\QueryException;
use App\Exceptions\InvalidRoleException;
use Illuminate\Auth\AuthenticationException;
use App\Exceptions\UnauthorizedRoleException;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\UnauthorizedException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Spatie\Permission\Exceptions\UnauthorizedException as SpatieUnauthorizedException;


trait ApiExceptionHandlerTrait
{
    public function HandleApiException($request, $exception)
    {
        if ($exception instanceof MethodNotAllowedHttpException)
        {
            return $this->methodNotAllowedResponse([], $exception->getMessage());
        }

        if ($exception instanceof NotFoundHttpException || $exception instanceof ModelNotFoundException)
        {
            return $this->notFoundResponse([], exceptionMessage(__('messages.EXCEPTION_NOT_FOUND'), $exception));
        }

        if ($exception instanceof AuthenticationException)
        {
            return $this->unauthorizedResponse([], exceptionMessage(__('messages.EXCEPTION_NOT_AUTHENTICATED'), $exception));
        }

        if ($exception instanceof BadRequestHttpException)
        {
            return $this->badRequestResponse([], exceptionMessage(__('messages.EXCEPTION_BAD_HTTP'), $exception));
        }

        if ($exception instanceof ValidationException)
        {
            $message = (App::environment('production')) ? __('messages.EXCEPTION_VALIDATION') : $exception->getMessage();
            return $this->unprocessableResponse(['errors' => $exception->validator->getMessageBag()], $message);
        }

        if ($exception instanceof BadMethodCallException)
        {
            return $this->serverErrorResponse([], exceptionMessage(__('messages.EXCEPTION_BAD_METHOD'), $exception));
        }

        if ($exception instanceof ThrottleRequestsException)
        {
            return $this->throttleRequestsResponse([], exceptionMessage(__('messages.EXCEPTION_REQUEST_LIMIT'), $exception));
        }

        // if ($exception instanceof InvalidRoleException)
        // {
        //     auth()->user()->token()->revoke();
        //     return $this->unauthorizedResponse([], $exception->getMessage());
        // }

        // if ($exception instanceof UnauthorizedRoleException)
        // {
        //     return $this->unauthorizedResponse([], $exception->getMessage());
        // }

        // if ($exception instanceof SpatieUnauthorizedException)
        // {
        //     return $this->unauthorizedResponse([], exceptionMessage(__('messages.EXCEPTION_SPATIE_PERMISSION'), $exception));
        // }

        if ($exception instanceof UnauthorizedException || $exception instanceof AuthorizationException || $exception instanceof AccessDeniedHttpException)
        {
            return $this->forbiddenResponse([], exceptionMessage(__('messages.EXCEPTION_NOT_AUTHORIZED'), $exception));
        }

        if ($exception instanceof QueryException || $exception instanceof HttpResponseException || $exception instanceof HttpException)
        {
            return $this->serverErrorResponse([], exceptionMessage(__('messages.EXCEPTION_HTTP_RESPONSE'), $exception));
        }


        return $this->errorResponse([], $exception->getMessage(), isValidHttpStatus((int)$exception->getCode()) ? (int)$exception->getCode() : 500);
    }
}
