<?php

namespace App\Traits\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LogicException;

trait HasCompositePrimaryKey
{
    public function __construct()
    {
        if (!$this instanceof Model) {
            throw new LogicException('This trait can only be used for Eloquent models.');
        }
    }

    protected function setKeysForSaveQuery($query): Builder
    {
        $keys = $this->getKeyName();
        if(!is_array($keys)){
            return parent::setKeysForSaveQuery($query);
        }

        foreach($keys as $key){
            $query->where($key, '=', $this->getAttribute($key));
        }

        return $query;
    }

    protected function getKeyForSaveQuery(): mixed
    {
        $keys = $this->getKeyName();
        if (is_array($keys)) {
            $keysForQuery = [];
            foreach ($keys as $key) {
                $keysForQuery[$key] = $this->getAttribute($key);
            }
            return $keysForQuery;
        }

        return $this->getAttribute($keys);
    }
}
