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
        Schema::table('user_specialists', function (Blueprint $table) {
            $table->bigInteger('category_event_id')->unsigned()->nullable();
            $table->foreign('category_event_id')->references('id')->on('category_events')->onDelete('cascade');;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_specialists', function (Blueprint $table) {
           
        });
    }
};
