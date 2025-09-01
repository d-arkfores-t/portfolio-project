<?php

use App\Models\Platform;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlatformTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(Platform::TABLE_NAME, function (Blueprint $table) {
            $table->id();
            $table->string('client_id');
            $table->string('name');
            $table->string('web_address')->default(config('services.multi-tenant-lms.domain'));
            $table->string('access_key')->nullable();
            $table->longText('notes')->nullable();

            $table->index(['client_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(Platform::TABLE_NAME);
    }
}
