<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('votegoal_goals', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->integer('target_votes');
            $table->integer('current_votes')->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('votegoal_rewards', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('goal_id');
            $table->integer('threshold');
            $table->text('commands');
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('goal_id')->references('id')->on('votegoal_goals')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('votegoal_rewards');
        Schema::dropIfExists('votegoal_goals');
    }
};