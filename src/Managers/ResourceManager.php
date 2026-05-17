<?php

namespace Hexatex\LaravelMisc\Managers;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Used to register and get the proper JsonResource for a Model.
 *
 * Example usage:
 * ResourceManager::register(Post::class, PostResource::class);
 * ResourceManager::get(Post::class); // returns PostResource::class
 * ResourceManager::get(UnregisteredModel::class); // returns NullResource::class
 */
abstract class ResourceManager
{
    public static function register(string $modelClass, string $extends): void
    {
        static::$resources[$modelClass] = $extends;
    }

    public static function get(?string $modelClass): ?string
    {
        return static::$resources[$modelClass] ?? static::returnNull();
    }

    public static function byInstance($object): ?string
    {
        return static::get(get_class($object));
    }

    public static function single($model)
    {
        return $model
            ? new (static::byInstance($model))($model)
            : new (static::returnNull())($model);
    }

    public static function collection($model)
    {
        return $model
            ? (static::byInstance($model))::collection($model)
            : new (static::returnNull())($model);
    }

    /*
     * Protected Methods
     */
    protected static function returnNull(): ?string
    {
        return NullResource::class;
    }
}

class NullResource extends JsonResource
{
    public function toArray($request)
    {
        return null;
    }
}
