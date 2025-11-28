<?php

namespace App\Core;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Route
{
    public $http_method;
    public $path;

    public function __construct(string $http_method, string $path)
    {
        $this->http_method = $http_method;
        $this->path = $path;
    }
}