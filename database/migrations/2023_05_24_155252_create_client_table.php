<?php

use App\Enums\ClientTierEnum;
use App\Models\Client;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(Client::TABLE_NAME, function (Blueprint $table) {
            $table->string('id')->unique();
            $table->string('email')->unique();
            $table->string('name');
            $table->enum('tier', ClientTierEnum::values());
            $table->text('notes')->nullable();

            $table->primary('id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(Client::TABLE_NAME);
    }
}
