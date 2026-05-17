<?php

namespace Hexatex\LaravelMisc\Enums;

use Hexatex\LaravelMisc\Contracts\Enums\StorageDisk as StorageDiskContract;

enum StorageDisk: string implements StorageDiskContract
{
    case local = 'local';
    case public = 'public';
    case s3 = 's3';
}
