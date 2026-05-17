<?php

namespace Hexatex\LaravelMisc\Contracts;

use Hexatex\LaravelMisc\Contracts\Model;
use Laravel\Passport\HasApiTokens;

/**
 * @property int $id
 */
interface Authenticatable extends Model
{
}
