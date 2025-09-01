<?php

namespace Database\Factories;

use App\Enums\OrderItemTypeEnum;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        return [
            'id' => $this->faker->unique()->randomNumber(),
            'order_id' => ClientFactory::fakeClientId(),
            'order_item_type' => $this->faker->randomElement(OrderItemTypeEnum::values()),
            'total_licences' => $this->faker->randomNumber(),
            'name' => $this->faker->optional()->name,
            'platform_web_address' => null,
            'course_type' => 'wdt',
            'contract_start_date' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
