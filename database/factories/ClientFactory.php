<?php

namespace Database\Factories;

use App\Enums\ClientTierEnum;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'id' => $this::fakeClientId(),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'tier' => $this->faker->randomElement(ClientTierEnum::values()),
            'notes' => $this->faker->optional()->realText(100),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }

    /**
     * Reusable faker for client_id
     *
     * @return string
     */
    public static function fakeClientId(): string
    {
        return self::new()->faker->regexify('[A-Za-z0-9]{8}');
    }
}
