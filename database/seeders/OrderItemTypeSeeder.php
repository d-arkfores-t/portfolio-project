<?php

namespace Database\Seeders;

use App\Enums\OrderItemTypeEnum;
use App\Helpers\FormatHelper;
use App\Models\OrderItemType;
use Illuminate\Database\Seeder;

class OrderItemTypeSeeder extends Seeder
{
    /**
     * setup slugs as defined in OrderItemTypeEnum
     *
     * @return void
     */
    public function run(): void
    {
        $orderTypes = OrderItemTypeEnum::values();

        foreach ($orderTypes as $type) {
            if (OrderItemType::find($type) === null) {
                OrderItemType::factory()->create([
                    OrderItemType::PRIMARY => $type,
                    'name' => FormatHelper::snakeToTitle($type),
                ]);
            }
        }
    }
}
