<?php

namespace App\Http\Controllers\Api;

use App\Http\Traits\FlashTrait;
use App\Http\Traits\ApiResponsesTrait;

abstract class ApiBaseController
{
    use ApiResponsesTrait;

    /**
     * @var array
     */
    public $params = [];

    /**
     * @param $name
     * @param $value
     */
    public function __set($name, $value)
    {
        $this->params[$name] = $value;
    }

    /**
     * @param $name
     * @return mixed
     */
    public function __get($name)
    {
        return $this->params[$name];
    }

    /**
     * @param $name
     * @return bool
     */
    public function __isset($name)
    {
        return isset($this->params[$name]);
    }
}
