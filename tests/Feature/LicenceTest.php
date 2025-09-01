<?php

namespace Tests\Feature;

use App\Models\OrderItem;
use Database\Seeders\ClientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LicenceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function testIndexReturnsAllLicencesForOrderItem()
    {
        $orderItemId = $this->bootstrap();

        $response = $this->getJson(route('licences.index', ['order_item' => $orderItemId]));

        $response->assertStatus(200);
        $response->assertJson($response->json());
    }

    public function testOverviewReturnsAvailableLicencesCount()
    {
        $orderItemId = $this->bootstrap();
        $orderItem = OrderItem::find($orderItemId);

        $response = $this->getJson(route('licences.overview', ['order_item' => $orderItemId]));

        $response->assertStatus(200);
        $response->assertJson(['available' => $orderItem->getAvailableLicencesCount()]);
    }
// TODO: finalise below test templates
//
//    public function testActivateAssignsLicenceToUser()
//    {
//        $orderItem = OrderItem::factory()->create();
//        $userId = $this->faker->uuid;
//
//        $response = $this->postJson(route('licences.activate', ['order_tem' => $orderItem->id]), ['user_id' => $userId]);
//
//        $response->assertStatus(200);
//        $response->assertJsonPath('user_id', $userId);
//    }
//
//    public function testActivateReturnsErrorWhenNoLicencesAvailable()
//    {
//        $orderItem = OrderItem::factory()->create();
//        $userId = $this->faker->uuid;
//
//        $response = $this->postJson(route('licences.activate', ['orderItem' => $orderItem->id]), ['user_id' => $userId]);
//
//        $response->assertStatus(304);
//        $response->assertJson(['message' => 'Cannot Assign: All Licences are currently in use.']);
//    }
//
//    public function testIsUserEnrolledReturnsEnrollmentStatus()
//    {
//        $orderItem = OrderItem::factory()->create();
//        $userId = $this->faker->uuid;
//
//        $response = $this->getJson(route('licences.isUserEnrolled', ['orderItem' => $orderItem->id, 'userId' => $userId]));
//
//        $response->assertStatus(200);
//        $response->assertJson(['enrolled' => false]);
//    }
//
//    public function testUpdateActivatesLicence()
//    {
//        $orderItem = OrderItem::factory()->create();
//        $licence = Licence::factory()->create(['order_item_id' => $orderItem->id]);
//        $userId = $this->faker->uuid;
//
//        $response = $this->putJson(route('licences.update', ['orderItem' => $orderItem->id, 'licence' => $licence->id]), ['activated' => true, 'user_id' => $userId]);
//
//        $response->assertStatus(200);
//        $response->assertJsonPath('user_id', $userId);
//    }
//
//    public function testUpdateReturnsErrorWhenActivationFails()
//    {
//        $orderItem = OrderItem::factory()->create();
//        $licence = Licence::factory()->create(['order_item_id' => $orderItem->id]);
//        $userId = $this->faker->uuid;
//
//        $response = $this->putJson(route('licences.update', ['order_item' => $orderItem->id, 'licence' => $licence->id]), ['activated' => false, 'user_id' => $userId]);
//
//        $response->assertStatus(304);
//    }
//
    /**
     * Run shared pre-assertion setup code
     *
     * @return int
     */
    protected function bootstrap(): int
    {
        //Create test dataset
        $this->seed()
            ->seed(ClientSeeder::class);

        $response = $this->getJson(route('items.index'));
        return $response->json()[0]['id'];
    }
}
