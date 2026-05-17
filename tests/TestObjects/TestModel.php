<?php

namespace Hexatex\LaravelMisc\Tests\TestObjects;

use Hexatex\LaravelMisc\IsModel;
use Hexatex\LaravelMisc\Model;

class TestModel extends Model
{
    use IsModel;

    public function belongsToRelation()
    {
        return $this->belongsTo(TestModel::class);
    }

    public function morphToRelation()
    {
        return $this->morphTo();
    }
}
