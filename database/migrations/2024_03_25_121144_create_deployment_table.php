<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeploymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('deployment', function (Blueprint $table) {
            $table->id();
            $table->enum('environment', ['staging', 'production']);
            $table->unsignedBigInteger('user');
            $table->unsignedBigInteger('course');
            $table->timestamps();

            $table->index(['user']);
            $table->index(['course']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('deployment');
    }
}
