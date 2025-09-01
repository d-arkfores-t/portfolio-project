<?php

namespace Database\Seeders\Testing;

use App\Enums\ClientTierEnum;
use App\Models\Client;
use App\Models\Course;
use App\Models\Bundle;
use App\Models\Platform;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Tests\Feature\ClientTest;
use Tests\Feature\CourseTest;

class ClientTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        //Create test specific Client
        Client::factory()->create([
            'id' => ClientTest::CLIENT_ID,
            'tier' => ClientTierEnum::TIER_1->value
        ]);
    }
}
