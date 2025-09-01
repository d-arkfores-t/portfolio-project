<?php

use App\Models\OrderItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(OrderItem::TABLE_NAME, function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('order_item_type');
            $table->string('course_type')->nullable();
            $table->unsignedBigInteger('bundle')->nullable();
            $table->dateTime('contract_start_date')->nullable();
            $table->dateTime('contract_end_date')->nullable();
            $table->integer('total_licences')->default(0);
            $table->string('platform_web_address')->nullable();
            $table->string('order_id');
            $table->string('client_id');

            $table->timestamps();

            $table->index(['order_id']);
            $table->index(['client_id']);
            $table->index(['order_item_type']);
            $table->index(['course_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(OrderItem::TABLE_NAME);
    }
}
