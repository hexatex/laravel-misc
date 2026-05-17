<?php

namespace Hexatex\LaravelMisc;

use Hexatex\LaravelMisc\Contracts\Model;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected DatabaseManager $db;

    protected $service;

    /**
     * Relationships to load with indexLoad()
     *
     * @property string[] $indexLoad
     */
    protected $indexLoad = [];

    /**
     * Relationships to load with load()
     *
     * @property string[] $load
     */
    protected $load = [];

    public function __construct()
    {
        $this->db = \App::make('Illuminate\Database\DatabaseManager');
    }

    /*
     * Protected Methods
     */
    /**
     * Load relationships for index routes
     * 
     * @param Model[]|Collection|LengthAwarePaginator $collection
     */
    protected function indexLoad(Collection|LengthAwarePaginator $collection): void
    {
        $collection->loadMissing($this->indexLoad);
    }

    /**
     * Load relationships for single record routes
     */
    protected function load(Model $model): void
    {
        $model->loadMissing($this->load);
    }
}
