<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItemType extends Model
{
    use HasFactory;

    public const TABLE_NAME = 'order_item_type';
    public const PRIMARY = 'id';
    protected $table = self::TABLE_NAME;
    protected $primaryKey = self::PRIMARY;
    protected $fillable = [
        'name'
    ];
    public $timestamps = false;

    /**
     * @return HasMany
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
