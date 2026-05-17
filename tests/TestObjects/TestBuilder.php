<?php

namespace Hexatex\LaravelMisc\Tests\TestObjects;

use Hexatex\LaravelMisc\Contracts\Model;
use Hexatex\LaravelMisc\Patterns\Builder;

class TestBuilder extends Builder
{
    public function __construct(array $fill, Model $model)
    {
        $this->fill = $fill;
        $this->model = $model;
    }
}
