<?php

use App\Enums\ConnectorTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConnectorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('connector', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('bundle_id')->nullable();
            $table->enum('type', ConnectorTypeEnum::values());
            $table->unsignedBigInteger('course_id')->nullable();
            $table->string('client_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('connector');
    }
}
