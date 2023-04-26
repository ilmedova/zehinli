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
        Schema::create('category_event_bonuses', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('category_event_id')->unsigned();
            $table->foreign('category_event_id')->references('id')->on('category_events')->onDelete('cascade');
            $table->bigInteger('bonus_id')->unsigned();
            $table->foreign('bonus_id')->references('id')->on('bonuses')->onDelete('cascade');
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
        Schema::dropIfExists('category_event_bonuses');
    }
};
