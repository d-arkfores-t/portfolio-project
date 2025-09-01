<?php

namespace Tests\Feature;

use App\Enums\ClientTierEnum;
use App\Enums\OrderItemTypeEnum;
use App\Events\OrderItemCreatedEvent;
use App\Events\UserLicencesAddedEvent;
use App\Models\Client;
use App\Models\OrderItem;
use App\Models\Platform;
use Database\Seeders\Testing\OrderItemTestSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

/**
 * Feature test for OrderItem creation.
 */
class OrderItemTest extends TestCase
{
    use RefreshDatabase;

    public const URL = 'api/orders/items';

    public const CLIENT_ID = 'test_id';

    protected array $requestBody = [
            "name" => "Test Order Item",
            "client_id" => self::CLIENT_ID,
            "order_id" => "test_order_F76482",
            "course_type" => 'wdt',
            "start_date" => "06/09/2023, 17:29:00",
            "end_date" => "07/09/2023, 17:29:00",
            "total_licences" => 10,
        ];

    public function __construct(?string $name = null, array $data = [], $dataName = '')
    {
        parent::__construct($name, $data, $dataName);
        $this->requestBody['course_type'] = 'wdt';
    }

    /**
     * Test the creation of a platform order-item
     *
     * @return void
     */
    public function test_create_platform_order(): void
    {
        $this->bootstrap();

        //Run mock request
        $response = $this->json('post', OrderItemTest::URL, $this->requestBody + [
            "platform" => ClientTierEnum::TIER_3->value,
            "platform_name" => 'Test Platform B98761',
            "courses" => "[]",
        ]);

        $orderItem = $this->commonAssertions($response);

        //Assert correct Client was persisted
        $this->assertDatabaseHas(Client::TABLE_NAME, [
            'id' => static::CLIENT_ID,
            'tier' => ClientTierEnum::TIER_3->value,
        ]);

        //Assert correct platform info was persisted
        $this->assertDatabaseHas(Platform::TABLE_NAME, [
            'name' => 'Test Platform B98761',
            'client_id' => static::CLIENT_ID,
        ]);

        //Assert client->platform relationship was created
        $clientPlatforms = Client::find(static::CLIENT_ID)->platforms->count();
        $this->assertEquals(1, $clientPlatforms);

        //Assert correct order-item info was persisted
        $this->assertDatabaseHas(OrderItem::TABLE_NAME, [
            'order_id' => 'test_order_F76482',
            'client_id' => static::CLIENT_ID,
            'order_item_type' => OrderItemTypeEnum::PLATFORM->value,
        ]);
    }

    /**
     * Test the creation of a course order-item
     *
     * @return void
     */
    public function test_create_course_order(): void
    {
        $this->bootstrap();

        //Run mock request
        $response = $this->json('post', OrderItemTest::URL, $this->requestBody + [
            "courses" => "[2,3,4]",
        ]);

        $response->assertCreated();
        $orderItem = $this->commonAssertions($response);

        //Assert course order-item was persisted
        $this->assertDatabaseHas(OrderItem::TABLE_NAME, [
            'order_id' => 'test_order_F76482',
            'order_item_type' => OrderItemTypeEnum::BUNDLE->value,
        ]);

        //Assert order-item<->course relationship was created
        $this->assertEquals(3, $orderItem->courses->count());
        $orderItem->courses->each(fn ($course) =>
            $this->assertContains($course->id, [2,3,4]
        ));
    }

    public function test_create_licences_order(): void
    {
        $this->bootstrap();

        //Run mock request
        $response = $this->json('post', OrderItemTest::URL, $this->requestBody + [
                "courses" => "[]",
        ]);

        $response->assertCreated();
        $orderItem = $this->commonAssertions($response);

        //Assert correct client was persisted
        $this->assertDatabaseHas(Client::TABLE_NAME, [
            'id' => static::CLIENT_ID,
        ]);

        //Assert course order-item was persisted
        $this->assertDatabaseHas(OrderItem::TABLE_NAME, [
            'order_id' => 'test_order_F76482',
        ]);
    }

    /**
     * Run shared pre-assertion setup code
     *
     * @return void
     */
    protected function bootstrap()
    {
        //Create test dataset
        $this->seed()
            ->seed(OrderItemTestSeeder::class);

        //Mock Event facade
        Event::fake();
    }

    /**
     * Run assertions needed on all tests
     *
     * Returns orderItem to be used on further assertions
     *
     * @return OrderItem
     */
    protected function commonAssertions(): OrderItem
    {
        //Assert events dispatched
        Event::assertDispatched(OrderItemCreatedEvent::class);
        Event::assertDispatched(UserLicencesAddedEvent::class);

        //Assert correct client was persisted
        $this->assertDatabaseHas(Client::TABLE_NAME, [
            'id' => static::CLIENT_ID,
        ]);

        //Assert correct order-item was persisted
        $orderItem = OrderItem::where('order_id', '=', 'test_order_F76482')->first();
        $this->assertInstanceOf(OrderItem::class, $orderItem);

        $orderItemLicences = $orderItem->licences()->count();
        $this->assertEquals(10, $orderItemLicences);

        //Assert client->order-item relationship was created
        $clientOrderItems = Client::find(static::CLIENT_ID)->orderItems->contains($orderItem);
        $this->assertGreaterThanOrEqual(1, $clientOrderItems);

        return $orderItem;
    }
}
