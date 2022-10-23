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
        Schema::create('quizes', function (Blueprint $table) {
            $table->id();
            $table->text('title')->nullable();
            $table->integer('day')->nullable()->default(0);
            $table->text('description')->nullable();
            $table->text('type')->nullable();
            $table->dateTime('from')->nullable();
            $table->dateTime('to')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status')->nullable()->default(0);
            $table->boolean('main_screen')->nullable()->default(0);
            $table->integer('limit_per_day')->nullable()->default(0);
            $table->boolean('has_started')->default(0)->nullable();
            $table->boolean('has_ended')->default(0)->nullable();
            $table->boolean('can_participate')->default(0)->nullable();
            $table->double('price')->default(0)->nullable();
            $table->integer('duration_in_minutes')->default(0)->nullable();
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
        Schema::dropIfExists('quizes');
    }
};
