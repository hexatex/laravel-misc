<?php

namespace Hexatex\LaravelMisc\Tests\Unit;

use Hexatex\LaravelMisc\Eloquent\Relations\MorphTo;
use Hexatex\LaravelMisc\IsModel;
use Hexatex\LaravelMisc\Model;
use Hexatex\LaravelMisc\Tests\TestCase;
use Hexatex\LaravelMisc\Tests\TestObjects\TestModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IsModelTest extends TestCase
{
    public function testBelongsTo()
    {
        // Arrange
        $testModel = new TestModel;

        // Act
        $result = $testModel->belongsToRelation();

        // Assert
        $this->assertInstanceOf(BelongsTo::class, $result);
    }

    public function testMorphTo()
    {
        // Arrange
        $testModel = new TestModel;

        // Act
        $result = $testModel->morphToRelation();

        // Assert
        $this->assertInstanceOf(MorphTo::class, $result);
    }
}
