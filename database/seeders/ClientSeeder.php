<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Course;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        if (Client::all()->isEmpty()) {
            Client::factory()
                ->count(3)
                ->has(OrderItem::factory()->hasCourses(3)->hasLicences(3))
                ->create();
        }
    }
}
