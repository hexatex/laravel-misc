<?php

namespace Hexatex\LaravelMisc\Managers;

use Hexatex\LaravelMisc\Contracts\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use \RuntimeException;

/**
 * Used to register models implementing an interface.
 * It is used in validations to check if a model type is allowed, and what table to check if it exists.
 *
 * Example usage:
 * ModelManager::register(Post::class);
 */
abstract class ModelManager
{
    public static function register(string $modelClass): void
    {
        static::$models[$modelClass] = true;
    }

    public static function get(string $morphClass): Model
    {
        $modelClass = Relation::getMorphedModel($morphClass);
        $model = isset(static::$models[$modelClass]) ? resolve($modelClass) : null;

        if (!($model instanceof Model)) {
            $implementationManager = get_called_class();

            throw new RuntimeException("The {$morphClass} type has not been registered properly with {$implementationManager}");
        }

        return $model;
    }

    public static function exists(string $morphClass)
    {
        $modelClass = Relation::getMorphedModel($morphClass);

        return isset(static::$models[$modelClass]);
    }
}
