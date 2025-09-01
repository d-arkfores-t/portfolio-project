<?php

namespace Tests\Feature;

use App\Enums\ClientTierEnum;
use App\Models\Client;
use App\Models\Platform;
use Carbon\Carbon;
use Database\Seeders\Testing\ClientTestSeeder;
use Database\Seeders\Testing\CourseTestSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    const CLIENT_ID = 'test_client';
    const NOT_FOUND_CLIENT_ID = 9999999999999;
    const ENDPOINT_PATH = '/api/clients';

    protected array $requestBodyCreate = [
        'name' => 'test',
        'email' => 'test@wdtrust.org.uk',
        'tier' => ClientTierEnum::TIER_1->value,
        'created_at' => '',
        'platform_web_address' => 'https://wdtrust.org.uk',
        'notes' => 'testing',
    ];

    protected array $invalidRequestBodyCreate = [
        'name' => 't',
        'email' => 'test.wdtrust.org.uk',
        'tier' => 'invalid_tier',
        'created_at' => 'invalid_date',
        'platform_web_address' => 'http/wdtrust.org.uk',
    ];

    public function test_index_clients()
    {
        $this->seed(ClientTestSeeder::class);

        $response = $this->json('get', ClientTest::ENDPOINT_PATH);

        $response->assertOk();
        $response->decodeResponseJson()
            ->assertStructure([
                '*' => [
                    "id",
                    "email",
                    "name",
                    "tier",
                    "notes",
                    "created_at",
                    "updated_at"
                ]
            ]);
    }

    public function test_show_client()
    {
        $this->seed(ClientTestSeeder::class);

        $response = $this->json('get', ClientTest::ENDPOINT_PATH . '/' . self::CLIENT_ID);

        $response->assertOk();

        $response->assertJsonStructure([
            "id",
            "email",
            "name",
            "tier",
            "notes",
            "created_at",
            "updated_at"
        ]);

        $client = json_decode($response->getContent(), true);
        $this->assertNotEmpty($client['id']);
        $this->assertNotEmpty($client['email']);
        $this->assertNotEmpty($client['name']);
        $this->assertContains($client['tier'], ClientTierEnum::values());
        $this->assertIsNumeric(strtotime($client['created_at']));
        $this->assertIsNumeric(strtotime($client['updated_at']));
    }

    public function test_show_client_error_not_found()
    {
        $response = $this->json('get', static::ENDPOINT_PATH . '/' . static::NOT_FOUND_CLIENT_ID);
        $response->assertNotFound();
    }

    public function test_create_client()
    {
        $this->seed(ClientTestSeeder::class);
        $this->requestBodyCreate['created_at'] = Carbon::today()->toDateString();
        $response = $this->json('post', ClientTest::ENDPOINT_PATH, $this->requestBodyCreate);

        $response->assertCreated();

        $fields = $this->requestBodyCreate;
        unset($fields['platform_web_address']);

        //Assert correct order-item info was persisted
        $this->assertDatabaseHas(Client::TABLE_NAME, $fields);

        $this->assertDatabaseHas(Platform::TABLE_NAME, [
            'web_address' => $this->requestBodyCreate['platform_web_address'],
            'client_id' => $response->json('id'),
        ]);
    }

    public function test_create_client_error_already_exists()
    {
        $this->seed(ClientTestSeeder::class);
        $this->requestBodyCreate['created_at'] = Carbon::today()->toDateString();

        //Call twice to trigger 'exists' error on second attempt
        for ($i = 0; $i < 2; $i++) {
            $response = $this->json('post', static::ENDPOINT_PATH, $this->requestBodyCreate);
        }

        $response->assertUnprocessable();

        $response->decodeResponseJson()
            ->assertFragment([
                "message" => [
                    "email" => [
                        "The email has already been taken."
                    ],
                    "platform_web_address" => [
                        "The platform web address has already been taken."
                    ]
                ]
            ]);
    }

    public function test_create_client_error_invalid_data()
    {
        $this->seed(ClientTestSeeder::class);
        $response = $this->json('post', static::ENDPOINT_PATH, $this->invalidRequestBodyCreate);

        $response->assertUnprocessable();

        $response->decodeResponseJson()
            ->assertFragment([
                "message" => [
                    "name" => [
                        "The name must be at least 3 characters."
                    ],
                    "email" => [
                        "The email must be a valid email address."
                    ],
                    "platform_web_address" => [
                        "The platform web address must be a valid URL."
                    ],
                    "created_at" => [
                        "The created at is not a valid date."
                    ],
                    "tier" => [
                        "The selected tier is invalid."
                    ],
                    "notes" => [
                        "The notes field must be present."
                    ],
                ]
            ]);
    }
}
