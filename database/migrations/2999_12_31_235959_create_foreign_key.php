<?php

use App\Models\Client;
use App\Models\Connector;
use App\Models\ConnectorOrderItem;
use App\Models\Course;
use App\Models\CourseOrderItem;
use App\Models\CourseType;
use App\Models\Licence;
use App\Models\OrderItem;
use App\Models\OrderItemType;
use App\Models\Platform;
use App\Models\User;
use App\Models\Bundle;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForeignKey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        /**
         * Order-Item Foreign Keys
         */
        Schema::table(OrderItem::TABLE_NAME, function (Blueprint $table) {
            $table->foreign('client_id')
                ->references('id')
                ->on(Client::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('order_item_type')
                ->references(OrderItemType::PRIMARY)
                ->on(OrderItemType::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('course_type')
                ->references('id')
                ->on(CourseType::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('bundle_id')
                ->references('id')
                ->on(Bundle::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * Platform Foreign Keys
         */
        Schema::table(Platform::TABLE_NAME, function (Blueprint $table) {
            $table->foreign('client_id')
                ->references('id')
                ->on(Client::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * Licence Foreign Keys
         */
        Schema::table(Licence::TABLE_NAME, function (Blueprint $table) {
            $table->foreign('order_item_id')
                ->references('id')
                ->on(OrderItem::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('course_id')
                ->references('id')
                ->on(Course::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * CourseOrderItem Foreign Keys
         */
        Schema::table(CourseOrderItem::TABLE_NAME, function (Blueprint $table) {
            $table->foreign('course_id')
                ->references('id')
                ->on(Course::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('order_item_id')
                ->references('id')
                ->on(OrderItem::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * CourseOrderItem Foreign Keys
         */
        Schema::table(ConnectorOrderItem::TABLE_NAME, function (Blueprint $table) {
            $table->foreign('connector_id')
                ->references('id')
                ->on(Connector::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('order_item_id')
                ->references('id')
                ->on(OrderItem::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * Deployment Foreign Keys
         */
        Schema::table('deployment', function (Blueprint $table) {
            $table->foreign('user')
                ->references('id')
                ->on(User::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('course')
                ->references('id')
                ->on(Course::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * Course Foreign Keys
         */
        Schema::table(Course::TABLE_NAME, function (Blueprint $table) {
            $table->foreign('course_type')
                ->references('id')
                ->on(CourseType::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * Course Foreign Keys
         */
        Schema::table(Connector::TABLE_NAME, function (Blueprint $table) {
            $table->foreign('course_id')
                ->references('id')
                ->on(Course::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('client_id')
                ->references('id')
                ->on(Client::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('bundle_id')
                ->references('id')
                ->on(Bundle::TABLE_NAME)
                ->onDelete('cascade');
        });

        /**
         * UserCourseProgress Foreign Keys
         */
        Schema::table('user_course_progress', function (Blueprint $table) {
            $table->foreign('course_id')
                ->references('id')
                ->on(Course::TABLE_NAME)
                ->onDelete('cascade');
            $table->foreign('client_id')
                ->references('id')
                ->on(Client::TABLE_NAME)
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table(OrderItem::TABLE_NAME, function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropForeign(['order_item_type']);
            $table->dropForeign(['course_type']);
        });
        Schema::table(Platform::TABLE_NAME, function (Blueprint $table) {
            $table->dropForeign(['client_id']);
        });
        Schema::table(Licence::TABLE_NAME, function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
            $table->dropForeign(['course_id']);
        });
        Schema::table(CourseOrderItem::TABLE_NAME, function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['order_item_id']);
        });
        Schema::table('deployment', function (Blueprint $table) {
            $table->dropForeign(['user']);
            $table->dropForeign(['course']);
        });
        Schema::table('course', function (Blueprint $table) {
            $table->dropForeign(['course_type']);
        });
        Schema::table('user_course_progress', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['client_id']);
        });
    }
}
