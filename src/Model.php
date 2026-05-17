<?php

namespace Hexatex\LaravelMisc;

use Hexatex\LaravelFiltered\Filtered;
use Hexatex\LaravelMisc\Contracts\Model as ModelContract;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as BaseModel;

abstract class Model extends BaseModel implements ModelContract
{
    use IsModel, Filtered, HasFactory, HasUlids;
}
