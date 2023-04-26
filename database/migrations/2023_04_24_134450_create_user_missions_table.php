<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_missions', function (Blueprint $table) {
            $table->id();
            $table->integer('right_count');
            $table->integer('wrong_count');
            $table->double('time_spent')->nullable();
            $table->boolean('has_started')->default(0);
            $table->boolean('has_ended')->default(0)->nullable();
            $table->boolean('passed')->default(0)->nullable();
            $table->bigInteger('category_event_id')->unsigned();
            $table->foreign('category_event_id')->references('id')->on('category_events')->onDelete('cascade');
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('user_missions');
    }
};
