<?php

namespace Hexatex\LaravelMisc\Managers;

use Hexatex\LaravelMisc\Contracts\Model;
use Hexatex\LaravelMisc\FormRequest;

/**
 * Used to register and get the proper FormRequest for a Model.
 *
 * Example usage:
 * RequestManager::register(Post::class, PostRequest::class);
 * RequestManager::get(Post::class); // returns new PostRequest
 * RequestManager::get(UnregisteredModel::class); // returns new NullRequest
 */
abstract class RequestManager
{
    public static function register(string $morphClass, string $requestClass): void
    {
        static::$requests[$morphClass] = $requestClass;
    }

    public static function get(?string $morphClass): FormRequest
    {
        return new (static::$requests[$morphClass] ?? static::returnNull());
    }

    /*
     * Protected Methods
     */
    protected static function returnNull(): string
    {
        return NullRequest::class;
    }
}

class NullRequest extends FormRequest
{
    public function rules()
    {
        return [];
    }
}
