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
        Schema::create('clients', function (Blueprint $table) {
            $table->id('client_id');
            $table->string('fullname');
            $table->string('contact_number');
            $table->string('port')->nullable();
            $table->string('address');
            $table->string('status')->default('active');
            $table->date('date_registered');
            $table->date('reconnection_date')->nullable();
            $table->decimal('balance', 10, 2)->nullable();
            $table->timestamp('date_archived')->nullable();
            $table->foreignId('area_id')->constrainted('ares','area_id')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrainted('plans','plan_id')->cascadeOnDelete();

            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clients');
    }
};
