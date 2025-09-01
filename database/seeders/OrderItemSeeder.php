<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Course;
use App\Models\Bundle;
use App\Models\OrderItem;
use Database\Factories\CourseFactory;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $orderItem = OrderItem::factory()->create();
        Course::factory()->create([
            'order_item_id' => $orderItem->id,
        ]);
    }
}
