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
        Schema::table('user_mission_questions', function (Blueprint $table) {
            $table->enum('bonus_type',['rocket', 'bomba', 'jocker', '5050', 'audience_help'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_mission_questions', function (Blueprint $table) {
            //
        });
    }
};
