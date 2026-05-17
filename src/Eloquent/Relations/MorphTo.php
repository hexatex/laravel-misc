<?php

namespace Hexatex\LaravelMisc\Eloquent\Relations;

use Hexatex\LaravelMisc\Contracts\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo as BaseMorphTo;

class MorphTo extends BaseMorphTo
{
    /**
     * @throws \InvalidArgumentException
     */
    public function associateMorph(?string $id, ?string $type): Model
    {
        if (empty($id) !== empty($type)) {
            throw new \InvalidArgumentException('Invalid argument provided. Either both parameters must be null or not null.');
        }

        $this->getParent()->setAttribute($this->foreignKey, $id);
        $this->getParent()->setAttribute($this->morphType, $type);

        return $this->getParent();
    }
}
