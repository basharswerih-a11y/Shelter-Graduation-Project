<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNeedStatusHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('need_status_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('need_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('need_id')->references('id')->on('needs')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['need_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('need_status_histories');
    }
}
