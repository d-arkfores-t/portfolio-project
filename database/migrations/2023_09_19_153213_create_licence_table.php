<?php

use App\Enums\LicenceTypeEnum;
use App\Models\Licence;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLicenceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(Licence::TABLE_NAME, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_item_id');
            $table->string('platform_user_id')->nullable();
            $table->string('platform_user_name')->nullable();
            $table->unsignedBigInteger('course_id')->nullable();
            $table->dateTime('activated')->default(null)->nullable();
            $table->enum('type', LicenceTypeEnum::values());
            $table->string('access_token')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();

            $table->index(['order_item_id']);
            $table->index(['platform_user_id']);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(Licence::TABLE_NAME);
    }
}
