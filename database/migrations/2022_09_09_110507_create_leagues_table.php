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
        Schema::create('leagues', function (Blueprint $table) {
            $table->id();
            $table->text('name')->nullable();
            $table->integer('from')->nullable();
            $table->integer('to')->nullable();
            $table->integer('index_1')->nullable();
            $table->integer('index_2')->nullable();
            $table->integer('index_3')->nullable();
            $table->integer('index_4')->nullable();
            $table->integer('index_5')->nullable();
            $table->boolean('default')->nullable()->default(0);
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
        Schema::dropIfExists('leagues');
    }
};
