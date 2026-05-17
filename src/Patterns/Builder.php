<?php

namespace Hexatex\LaravelMisc\Patterns;

use Hexatex\LaravelMisc\Contracts\Model;
use \InvalidArgumentException;

abstract class Builder
{
    protected array $fill;
    protected Model $model;

    /*
     * Protected Methods
     */
    protected function fill(): void
    {
        $this->model->fill($this->fill);
    }

    protected function associate(string $field, ?Model $relatedModel, bool $nullable = false): void
    {
        if (!$nullable && $relatedModel === null) {
            throw new InvalidArgumentException("The {$field} cannot be null.");
        }

        $this->model->{$field}()->associate($relatedModel);
    }

    /**
     * The id is required in the fill array for the given field key.
     *
     * @throws InvalidArgumentException
     */
    protected function associateId(string $field, bool $nullable = false): void
    {
        $id = $this->fill[$field]['id'] ?? null;

        if (!$nullable && empty($id)) {
            throw new InvalidArgumentException("The {$field} id field cannot be null.");
        }

        $this->model->{$field}()->associate($id);
    }

    /**
     * The id and morph_class are required in the fill array for the given field key.
     *
     * @throws InvalidArgumentException
     */
    protected function associateMorph(string $field, bool $nullable = false): void
    {
        $id = $this->fill[$field]['id'] ?? null;
        $type = $this->fill[$field]['morph_class'] ?? null;

        if (empty($id) || empty($type)) {
            if (!$nullable) {
                throw new InvalidArgumentException("The {$field} id and morph_class fields cannot be null.");
            }

            $this->model->{$field}()->associate(null);

            return;
        }

        $this->model->{$field}()->associateMorph($id, $type);
    }

    protected function set(string $field, bool $nullable = false, bool $required = true): void
    {
        if (!array_key_exists($field, $this->fill)) {
            if (!$required) {
                return;
            }

            throw new InvalidArgumentException("The {$field} field is required.");
        }

        $value = $this->fill[$field] ?? null;

        if (!$nullable && $value === null) {
            throw new InvalidArgumentException("The {$field} field cannot be null.");
        }

        $this->model->setAttribute($field, $value);
    }
}
