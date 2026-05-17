<?php

namespace Hexatex\LaravelMisc\Tests\Unit\Patterns;

use Hexatex\LaravelMisc\Contracts\Model;
use Hexatex\LaravelMisc\Eloquent\Relations\MorphTo;
use Hexatex\LaravelMisc\Model as BaseModel;
use Hexatex\LaravelMisc\Patterns\Builder;
use Hexatex\LaravelMisc\Tests\TestCase;
use Hexatex\LaravelMisc\Tests\TestObjects\TestBuilder;
use Hexatex\LaravelMisc\Tests\TestObjects\TestModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use \InvalidArgumentException;
use \Mockery;
use \ReflectionClass;

class AbstractBuilderTest extends TestCase
{
    public function testAssociate_throwException()
    {
        // Arrange
        $model = $this->mockTestModel();
        $builder = new TestBuilder([], $model);

        // Act
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The belongsToRelation cannot be null.');

        $method = $this->getInaccessibleMethod(TestBuilder::class, 'associate');
        $method->invoke($builder, 'belongsToRelation', null);

        // Assert
        $this->fail('An exception should have been thrown.');
    }

    public function testAssociateId_throwException()
    {
        // Arrange
        $builder = new TestBuilder([], $this->mockTestModel());

        // Expect an InvalidArgumentException to be thrown with the specified message
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The belongsToRelation id field cannot be null.');

        // Act
        $method = $this->getInaccessibleMethod(TestBuilder::class, 'associateId');
        $method->invoke($builder, 'belongsToRelation');

        // Assert
        $this->fail('An exception should have been thrown.');
    }

    public function testAssociateMorph_throwException()
    {
        // Arrange
        $builder = new TestBuilder([], $this->mockTestModel());

        // Expect an InvalidArgumentException to be thrown with the specified message
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The morphToRelation id and morph_class fields cannot be null.');

        // Act
        $method = $this->getInaccessibleMethod(TestBuilder::class, 'associateMorph');
        $method->invoke($builder, 'morphToRelation');

        // Assert
        $this->fail('An exception should have been thrown.');
    }

    public function testAssociate_nullable()
    {
        // Arrange
        $fill = [];
        $model = $this->mockTestModel();
        $builder = new TestBuilder($fill, $model);
        $belongsTo = Mockery::mock(BelongsTo::class);

        // Act
        $model
            ->shouldReceive('belongsToRelation')
            ->once()
            ->andReturn($belongsTo);

        $belongsTo
            ->shouldReceive('associate')
            ->with(null)
            ->once();

        $method = $this->getInaccessibleMethod($builder, 'associate');
        $method->invoke($builder, 'belongsToRelation', null, true);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testAssociateId_nullable()
    {
        // Arrange
        $fill = [];
        $model = $this->mockTestModel();
        $builder = new TestBuilder($fill, $model);
        $belongsTo = Mockery::mock(BelongsTo::class);

        // Act
        $model
            ->shouldReceive('belongsToRelation')
            ->once()
            ->andReturn($belongsTo);

        $belongsTo
            ->shouldReceive('associate')
            ->with(null)
            ->once();

        $method = $this->getInaccessibleMethod(TestBuilder::class, 'associateId');
        $method->invoke($builder, 'belongsToRelation', true);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testAssociateMorph_nullable()
    {
        // Arrange
        $fill = [];
        $model = $this->mockTestModel();
        $builder = new TestBuilder($fill, $model);
        $morphTo = Mockery::mock(MorphTo::class);

        // Act
        $model
            ->shouldReceive('morphToRelation')
            ->once()
            ->andReturn($morphTo);

        $morphTo
            ->shouldReceive('associate')
            ->with(null)
            ->once();

        $method = $this->getInaccessibleMethod(TestBuilder::class, 'associateMorph');
        $method->invoke($builder, 'morphToRelation', true);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testAssociate()
    {
        // Arrange
        $fill = [];
        $model = $this->mockTestModel();
        $builder = new TestBuilder($fill, $model);
        $belongsTo = Mockery::mock(BelongsTo::class);

        // Act
        $model
            ->shouldReceive('belongsToRelation')
            ->once()
            ->andReturn($belongsTo);

        $belongsTo
            ->shouldReceive('associate')
            ->with($model)
            ->once();

        $method = $this->getInaccessibleMethod($builder, 'associate');
        $method->invoke($builder, 'belongsToRelation', $model);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testAssociateId()
    {
        // Arrange
        $fill = [
            'belongsToRelation' => ['id' => 'abc'],
        ];
        $model = $this->mockTestModel();
        $builder = new TestBuilder($fill, $model);
        $belongsTo = Mockery::mock(BelongsTo::class);

        // Act
        $model
            ->shouldReceive('belongsToRelation')
            ->once()
            ->andReturn($belongsTo);

        $belongsTo
            ->shouldReceive('associate')
            ->with('abc')
            ->once();

        $method = $this->getInaccessibleMethod(TestBuilder::class, 'associateId');
        $method->invoke($builder, 'belongsToRelation');

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testAssociateMorph()
    {
        // Arrange
        $fill = [
            'morphToRelation' => ['id' => 'abc', 'morph_class' => 'test-type'],
        ];
        $model = $this->mockTestModel();
        $builder = new TestBuilder($fill, $model);
        $morphTo = Mockery::mock(MorphTo::class);

        // Act
        $model
            ->shouldReceive('morphToRelation')
            ->once()
            ->andReturn($morphTo);

        $morphTo
            ->shouldReceive('associateMorph')
            ->with('abc', 'test-type')
            ->once();

        $method = $this->getInaccessibleMethod(TestBuilder::class, 'associateMorph');

        $method->invoke($builder, 'morphToRelation');

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testSet(bool $notSet = false, bool $isNull = false, bool $isNullable = false, bool $isRequired = true)
    {
        // Arrange
        $fill = [];

        if (!$notSet) {
            $fill['test-field'] = $isNull ? null : 'test-value';
        }

        $model = $this->mockTestModel();
        $builder = new TestBuilder($fill, $model);

        // Act
        if ($isNull && !$isNullable) {
            $this->expectException(InvalidArgumentException::class);
            $this->expectExceptionMessage('The test-field field cannot be null.');
        }

        if ($isRequired && $notSet) {
            $this->expectException(InvalidArgumentException::class);
            $this->expectExceptionMessage('The test-field field is required.');
        }

        if (!$notSet && !$isNull) {
            $model
                ->shouldReceive('setAttribute')
                ->once()
                ->with('test-field', $fill['test-field']);
        }

        if ($isNull && $isNullable) {
            $model
                ->shouldReceive('setAttribute')
                ->once()
                ->with('test-field', null);
        }

        $method = $this->getInaccessibleMethod(TestBuilder::class, 'set');
        $method->invoke($builder, 'test-field', $isNullable, $isRequired);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testSet_notSet_isRequired()
    {
        $this->testSet(notSet: true, isNull: false, isNullable: false, isRequired: true);
    }

    public function testSet_notSet_notRequired()
    {
        $this->testSet(notSet: true, isNull: false, isNullable: false, isRequired: false);
    }

    public function testSet_isNull_isNullable()
    {
        $this->testSet(notSet: false, isNull: true, isNullable: true, isRequired: true);
    }

    public function testSet_isNull_notNullable()
    {
        $this->testSet(notSet: false, isNull: true, isNullable: false, isRequired: true);
    }

    /*
     * Protected Methods
     */
    protected function mockTestModel()
    {
        return Mockery::mock(TestModel::class);
    }
}
