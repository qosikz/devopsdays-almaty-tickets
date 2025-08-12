<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('lastname', 200);
            $table->string('firstname', 200);
            $table->string('position', 200)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 200)->unique()->nullable();
            $table->string('company', 200)->nullable();
            $table->string('price', 200)->nullable();
            $table->string('came_from', 200)->nullable();
            $table->string('payment_status', 200)->nullable();
            $table->string('city', 200)->nullable();
            $table->string('shirt_size', 200)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visitors');
    }
}
