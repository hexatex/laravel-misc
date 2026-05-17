<?php

namespace Hexatex\LaravelMisc\Tests\Unit;

use Hexatex\LaravelMisc\Eloquent\Relations\MorphTo;
use Hexatex\LaravelMisc\Tests\TestCase;
use Hexatex\LaravelMisc\Tests\TestObjects\TestModel;
use \Mockery;
use \InvalidArgumentException;

class MorphToTest extends TestCase
{
    public function testAssociateMorph(bool $nullId = false, bool $nullType = false)
    {
        // Arrange
        $modelMock = Mockery::mock(TestModel::class)->makePartial();
        $morphTo = new MorphTo($modelMock->newQuery(), $modelMock, 'guess_belongs_to_relation_id', null, 'guess_belongs_to_relation_type', 'guessBelongsToRelation');
        $morphTo = Mockery::mock($morphTo)->makePartial();
        $id = $nullId ? null : 'test-id';
        $type = $nullType ? null : 'test-type';

        // Act
        if (empty($id) !== empty($type)) {
            $this->expectException(InvalidArgumentException::class);
            $this->expectExceptionMessage('Invalid argument provided. Either both parameters must be null or not null.');
        } else {
            $modelMock
                ->shouldReceive('setAttribute')
                ->with('belongs_to_relation_id', $id);

            $modelMock
                ->shouldReceive('setAttribute')
                ->with('belongs_to_relation_type', $type);
        }

        $result = $morphTo->associateMorph($id, $type);

        // Assert
        if (empty($id) !== empty($type)) {
           $this->fail('An exception should have been thrown.');
        }

        $this->assertEquals($id, $result->getAttribute('guess_belongs_to_relation_id'));
        $this->assertEquals($type, $result->getAttribute('guess_belongs_to_relation_type'));
        $this->assertInstanceOf(TestModel::class, $result);
    }

    public function testAssociateMorph_nullId()
    {
        $this->testAssociateMorph(nullId: true);
    }

    public function testAssociateMorph_nullType()
    {
        $this->testAssociateMorph(nullType: true);
    }

    public function testAssociateMorph_nullId_nullType()
    {
        $this->testAssociateMorph(nullId: true, nullType: true);
    }
}
