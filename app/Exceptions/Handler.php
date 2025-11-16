<?php

namespace App\Exceptions;

use Exception;
use App\Http\Traits\ApiResponsesTrait;
use App\Exceptions\Traits\ApiExceptionHandlerTrait;

class Handler
{
    use ApiExceptionHandlerTrait, ApiResponsesTrait;

    public function HandleException(Exception $exception)
    {
        return $this->HandleApiException(request(), $exception);
    }
}
