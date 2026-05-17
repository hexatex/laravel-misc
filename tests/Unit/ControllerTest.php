<?php

namespace Hexatex\LaravelMisc\Tests\Unit;

use Hexatex\LaravelMisc\Contracts\Model;
use Hexatex\LaravelMisc\Controller;
use Hexatex\LaravelMisc\Tests\TestCase;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Eloquent\Collection;
use \Mockery;
use \ReflectionClass;

class TestController extends Controller
{
    protected $indexLoad = ['test-relation-1', 'test-relation-2'];
    protected $load = ['test-relation-3', 'test-relation-4'];
}

class ControllerTest extends TestCase
{
    public function testConstructor()
    {
        // Arrange
        $controller = new TestController();

        // Use reflection to access the db property
        $reflection = new ReflectionClass($controller);
        $dbProperty = $reflection->getProperty('db');
        $dbProperty->setAccessible(true);

        // Act
        $dbPropertyValue = $dbProperty->getValue($controller);

        // Assert
        $this->assertInstanceOf(DatabaseManager::class, $dbPropertyValue);
    }

    public function testIndexLoad()
    {
        // Arrange
        $controller = Mockery::mock(TestController::class);
        $collection = Mockery::mock(Collection::class);
        $method = $this->getInaccessibleMethod($controller, 'indexLoad');

        // Act
        $collection
            ->shouldReceive('loadMissing')
            ->once()
            ->with(['test-relation-1', 'test-relation-2']);

        $result = $method->invoke($controller, $collection);

        // Assert
        $this->addToAssertionCount(1);
    }

    public function testLoad()
    {
        // Arrange
        $controller = Mockery::mock(TestController::class);
        $model = Mockery::mock(Model::class);
        $method = $this->getInaccessibleMethod($controller, 'load');

        // Act
        $model
            ->shouldReceive('loadMissing')
            ->once()
            ->with(['test-relation-3', 'test-relation-4']);

        $result = $method->invoke($controller, $model);

        // Assert
        $this->addToAssertionCount(1);
    }
}
