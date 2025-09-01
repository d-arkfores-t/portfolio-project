<?php

namespace Database\Factories;

use App\Models\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlatformFactory extends Factory
{
    protected $model = Platform::class;

    public function definition(): array
    {
        return [
            'client_id' => ClientFactory::fakeClientId(),
            'name' => $this->faker->name(),
            'web_address' => $this->faker->url(),
            'access_key' => $this->faker->password(20),
            'notes' => $this->faker->realText(100),
        ];
    }
}
