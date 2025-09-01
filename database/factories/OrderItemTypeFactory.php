<?php

namespace Database\Factories;

use App\Models\OrderItemType;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemTypeFactory extends Factory
{
    protected $model = OrderItemType::class;

    public function definition(): array
    {
        return [
            OrderItemType::PRIMARY => strtolower($this->faker->word()),
            'name' => $this->faker->word(),
            'description' => $this->faker->text()
        ];
    }
}
