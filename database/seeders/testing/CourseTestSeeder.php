<?php

namespace Database\Seeders\Testing;

use App\Enums\ClientTierEnum;
use App\Models\Client;
use App\Models\Course;
use App\Models\Platform;
use Database\Seeders\CourseTypeSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Tests\Feature\CourseTest;

class CourseTestSeeder extends Seeder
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
            'id' => CourseTest::CLIENT_ID,
            'tier' => ClientTierEnum::TIER_1->value
        ]);

        Platform::factory()->create([
            'id' => CourseTest::PLATFORM_ID,
            'client_id' => CourseTest::CLIENT_ID,
        ]);

        Platform::factory()->create([
            'id' => CourseTest::PLATFORM_ID,
            'client_id' => CourseTest::CLIENT_ID,
        ]);

        (new CourseTypeSeeder())->run();

        //Create test courses
        Course::factory()
            ->create(['id' => CourseTest::COURSE_ID]);
    }
}
