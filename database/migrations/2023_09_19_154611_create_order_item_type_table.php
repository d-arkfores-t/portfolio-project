<?php

use App\Models\OrderItemType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderItemTypeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(OrderItemType::TABLE_NAME, function (Blueprint $table) {
            $table->string(OrderItemType::PRIMARY);
            $table->string('name');
            $table->longText('description')->nullable();

            $table->primary(OrderItemType::PRIMARY);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(OrderItemType::TABLE_NAME);
    }
}
