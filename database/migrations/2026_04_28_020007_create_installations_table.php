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
        Schema::create('installations', function (Blueprint $table) {
             $table->id('installation_id');
        $table->string('address');
        $table->date('installation_date');
        $table->dateTime('date_installed')->nullable();
        $table->string('status')->default('pending'); 
        $table->timestamp('date_created')->useCurrent();
        $table->timestamp('date_archived')->nullable();
        $table->foreignId('client_id')->constrainted('clients','client_id')->cascadeOnDelete();
        $table->foreignId('user_id')->constrainted('users','user_id')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('installations');
    }
};
