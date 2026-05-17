<?php

namespace Hexatex\LaravelMisc\Contracts;

use Hexatex\LaravelFiltered\Contracts\Filtered;
use Illuminate\Contracts\Database\Query\Builder;

/**
 * @property int $id
 * 
 * Read Only
 * @property-read int $id
 * 
 * @method static Builder|Model newQuery()
 */
interface Model extends Filtered
{
    public function __construct(array $attributes = []);
    public function delete();
    public function fill(array $attributes);
    public function getMorphClass();
    public function load($relations);
    public function loadMissing($relations);
    public function loadMorph($relation, $relations);
    public function newQuery();
    public function save(array $options = []);
    public function setAttribute($key, $value);
}
