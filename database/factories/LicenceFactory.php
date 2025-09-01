<?php

namespace Database\Factories;

use App\Enums\OrderItemTypeEnum;
use App\Models\Licence;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class LicenceFactory extends Factory
{
    protected $model = Licence::class;

    public function definition(): array
    {
        return [
            'order_item_id' => $this->faker->randomNumber(),
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addYear(),
        ];
    }
}
