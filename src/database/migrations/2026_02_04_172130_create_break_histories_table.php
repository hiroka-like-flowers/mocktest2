<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBreakHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('break_histories')) {
            Schema::create('break_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('break_id')->constrained('breaks')->onDelete('cascade');
                $table->dateTime('before_break_start')->nullable();
                $table->dateTime('before_break_end')->nullable();
                $table->dateTime('after_break_start')->nullable();
                $table->dateTime('after_break_end')->nullable();
                $table->text('note')->nullable();
                $table->string('actor_type')->comment('user or admin');
                $table->unsignedBigInteger('actor_id');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('break_histories');
    }
}