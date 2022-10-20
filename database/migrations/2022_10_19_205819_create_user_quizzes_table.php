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
        Schema::create('user_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('quiz_id')->references('id')->on('quizes')->onDelete('cascade');
            $table->integer('wrong_count')->nullable()->default(0);
            $table->integer('right_count')->nullable()->default(0);
            $table->double('time_spent')->nullable()->default(0);
            $table->foreignId('prize_id')->references('id')->on('prizes')->nullable();
            $table->integer('max_xp')->nullable()->default(0);
            $table->integer('actual_xp')->nullable()->default(0);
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
        Schema::dropIfExists('user_quizzes');
    }
};
