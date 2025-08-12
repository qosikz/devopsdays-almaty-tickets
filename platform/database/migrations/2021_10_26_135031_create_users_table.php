<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('lastname', 200);
            $table->string('firstname', 200);
            $table->string('middlename', 200)->nullable();
            $table->string('iin', 12)->nullable();
            $table->bigInteger('organization_id')->nullable();
            $table->string('position', 200)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 200)->unique()->nullable();
            $table->string('login', 200)->unique();
            $table->string('password')->nullable();
            $table->boolean('is_engineer')->default(false);
            $table->bigInteger('status_id');
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('status_id')->references('id')->on('statuses');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
