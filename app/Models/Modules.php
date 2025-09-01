<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Modules extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    public const TABLE_NAME = 'modules';
    protected $table = self::TABLE_NAME;

}
