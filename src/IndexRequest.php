<?php

namespace Hexatex\LaravelMisc;

abstract class IndexRequest extends FormRequest
{
    protected $maxRowsConfig = 'laravel-misc.max-rows-per-page';

    public function rules()
    {
        return $this->withPagination([]);
    }

    /*
     * Protected Methods
     */
    /**
     * Adds the usual pagination rules to your rules array.
     */
    protected function withPagination(array $rules): array
    {
        return array_merge([
            'descending' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer'],
            'rowsPerPage' => ['nullable', 'integer', 'max:' . $this->maxRowsPerPage()],
            'sortBy' => ['nullable', 'string', 'max:191'],
        ], $rules);
    }

    protected function maxRowsPerPage(): int
    {
        return config($this->maxRowsConfig);
    }
}
