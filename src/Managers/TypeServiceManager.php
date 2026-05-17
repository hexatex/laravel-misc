<?php

namespace Hexatex\LaravelMisc\Managers;

use Hexatex\LaravelMisc\Contracts\Model;
use \RuntimeException;

/**
 * Used to register Services by its Model.
 * This is used to identify what service to select when updating a polymorphic relationship
 *
 * Example usage:
 * TypeServiceManager::register(CustomCategoryType::class, CustomCategoryTypeService::class);
 * TypeServiceManager::get($customCategoryType->getMorphClass()); // returns CustomCategoryTypeService::class
 */
abstract class TypeServiceManager
{
    public static function register(string $modelClass, string $serviceClass): void
    {
        $model = new $modelClass;

        static::$services[$model->getMorphClass()] = $serviceClass;
    }

    public static function get(?string $morphClass): ?string
    {
        return static::$services[$morphClass] ?? null;
    }
}
