<?php

namespace Database\Seeders\Testing;

use App\Enums\ClientTierEnum;
use App\Models\Client;
use App\Models\Course;
use App\Models\Platform;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Tests\Feature\OrderItemTest;

class OrderItemTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        //Truncate platform table
        DB::table(Platform::TABLE_NAME)->delete();
        //Truncate courses table
        DB::table(Course::TABLE_NAME)->delete();

        //Create test specific Client
        Client::factory()->create([
            'id' => OrderItemTest::CLIENT_ID,
            'tier' => ClientTierEnum::TIER_1->value
        ]);

        //Create test courses
        Course::factory()
            ->count(3)
            ->sequence(['id' => 2, 'course_type' => 'wdt'], ['id' => 3, 'course_type' => 'wdt'], ['id' => 4, 'course_type' => 'wdt'])
            ->create();
    }
}
