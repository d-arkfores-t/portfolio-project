<?php

namespace Database\Factories;

use App\Models\Bundle;
use App\Models\CourseType;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseTypeFactory extends Factory
{
    protected $model = CourseType::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $title = $this->faker->words(3, true);
        return [
            'id' => $this->faker->unique()->randomElement(['wdt', 'kineo']),
            'name' => $title,
            'description' => $this->faker->optional()->sentence(12),
        ];
    }
}
