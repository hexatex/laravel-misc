<?php

namespace Hexatex\LaravelMisc;

use Hexatex\LaravelFiltered\Filtered;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelMisc\Contracts\Model;
use Hexatex\LaravelMisc\IsModel;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as BaseUser;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;

abstract class User extends BaseUser implements Model, Authenticatable
{
    /* Model */
    use IsModel;
    use Filtered;
    use HasFactory;
    use HasUlids;

    /* User */
    use HasApiTokens;
    use HasPermissions;
    use HasRoles;
}
