<?php

namespace Tests\Feature;

use App\Http\Clients\Moodle;
use App\Models\Course;
use Database\Seeders\Testing\CourseTestSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    const COURSE_ID = 1;
    const NOT_FOUND_COURSE_ID = 999999999999999;
    const PLATFORM_ID = 0;
    const CLIENT_ID = 'test_id';
    const PLATFORM_NAME = 'test_platform';
    const WEB_ADDRESS = 'https://www.google.com';
    const ENDPOINT_PATH = '/api/courses';
    const LONG_CHAR = 'OcyqoVZpaoKLnnpyPldBdbaAgzQWQUwZAwUtEPJOhQANQYOcyqoVZpaoKLnnpyPldBdbaAgzQWQUwZAwUtEPJOhQANQYOcyqoVZpaoKLnnpyPldBd';

    protected array $requestBodyUpdate = [
        'name' => 'test',
        'short_name' => 'test',
        'reference_code' => 'test',
        'library' => 'cstf',
    ];

    protected array $invalidRequestBodyUpdate = [
        'name' => 't',
        'short_name' => self::LONG_CHAR,
    ];

    protected array $requestBodyCreate = [
        'name' => 'test',
        'short_name' => 'test',
        'reference_code' => 'CH-00-01',
        'library' => 'cstf',
    ];

    protected array $invalidRequestBodyCreate = [
        'name' => 't',
        'short_name' => self::LONG_CHAR,
        'reference_code' => 't',
        'library' => 'invalid-library',
    ];

    public function test_index_courses()
    {
        $this->seed(CourseTestSeeder::class);

        $response = $this->json('get', static::ENDPOINT_PATH);

        $response->assertOk();
        $response->decodeResponseJson()
            ->assertStructure([
                '*' => [
                    "id",
                    "reference_code",
                    "name",
                    "short_name",
                    "scorm_type",
                    "library",
                    "created_at",
                    "updated_at"
                ]
            ]);
    }

    public function test_show_course()
    {
        $this->seed(CourseTestSeeder::class);

        $response = $this->json('get', static::ENDPOINT_PATH . '/' . static::COURSE_ID);

        $response->assertOk();

        $response->assertJsonStructure([
            "id",
            "reference_code",
            "name",
            "short_name",
            "scorm_type",
            "library",
            "created_at",
            "updated_at"
        ]);

        $course = json_decode($response->getContent(), true);
        $this->assertNotEmpty($course['name']);
        $this->assertIsNumeric(strtotime($course['created_at']));
        $this->assertIsNumeric(strtotime($course['updated_at']));
    }

    public function test_show_course_error_not_found()
    {
        $response = $this->json('get', static::ENDPOINT_PATH . '/' . static::NOT_FOUND_COURSE_ID);
        $response->assertNotFound();
    }

    public function test_create_course(): void
    {
        $this->seed(CourseTestSeeder::class);
        $response = $this->json('post', static::ENDPOINT_PATH, $this->requestBodyCreate);

        $response->assertCreated();

        //Assert correct order-item info was persisted
        $this->assertDatabaseHas(Course::TABLE_NAME, $this->requestBodyCreate);
    }

    public function test_create_course_error_already_exists()
    {
        $this->seed(CourseTestSeeder::class);

        //Call twice to trigger 'exists' error on second attempt
        for ($i = 0; $i < 2; $i++) {
            $response = $this->json('post', static::ENDPOINT_PATH, $this->requestBodyCreate);
        }

        $response->assertUnprocessable();

        $response->decodeResponseJson()
            ->assertFragment([
                "message" => [
                    "reference_code" => [
                        "The reference code has already been taken."
                    ]
                ]
            ]);
    }

    public function test_create_course_error_invalid_data()
    {
        $this->seed(CourseTestSeeder::class);
        $response = $this->json('post', static::ENDPOINT_PATH, $this->invalidRequestBodyCreate);

        $response->assertUnprocessable();

        $response->decodeResponseJson()
            ->assertFragment([
                "message" => [
                    "name" => [
                        "The name must be at least 3 characters."
                    ],
                    "short_name" => [
                        "The short name must not be greater than 100 characters."
                    ],
                    "reference_code" => [
                        "The reference code must be at least 3 characters."
                    ],
                    "library" => [
                        "The selected library is invalid."
                    ]
                ]
            ]);
    }

    public function test_update_course(): void
    {
        $this->prepare_course_update();

        //Run mock request
        $response = $this->json('patch', static::ENDPOINT_PATH . '/' . static::COURSE_ID, $this->requestBodyUpdate);

        $response->assertNoContent();
    }

    public function test_update_course_error_not_found()
    {
        $this->prepare_course_update();

        $response = $this->json(
            'patch',
            static::ENDPOINT_PATH . '/' . static::NOT_FOUND_COURSE_ID,
            $this->requestBodyUpdate
        );

        $response->assertNotFound();
    }

    public function test_update_course_error_invalid_data()
    {
        $this->prepare_course_update();

        $response = $this->json(
            'patch',
            static::ENDPOINT_PATH . '/' . static::COURSE_ID,
            $this->invalidRequestBodyUpdate
        );

        $response->assertUnprocessable();
    }

    protected function prepare_course_update()
    {
        $this->seed(CourseTestSeeder::class);

        $mock = $this->mock(Moodle::class);
        $mock->shouldReceive([
            'set' => $this->requestBodyUpdate,
            'configureClient' => null,
        ])
            ->withAnyArgs()
            ->andReturn([
                'id' => static::COURSE_ID,
                'short_name' => $this->requestBodyUpdate['short_name'],
            ]);
    }
}
