<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConnectorOrderItem extends Model
{
    public const TABLE_NAME = 'connector_order_item';
    protected $table = self::TABLE_NAME;

    protected $fillable = [];
}
