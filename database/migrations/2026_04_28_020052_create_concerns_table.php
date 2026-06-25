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
        Schema::create('concerns', function (Blueprint $table) {
            $table->id('concern_id');

        $table->text('concerns'); // description ng issue
        $table->string('status')->default('In Progress'); // open / in_progress / resolved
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
        Schema::dropIfExists('concerns');
    }
};
