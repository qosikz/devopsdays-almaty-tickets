<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganizationAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organization_addresses', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('organization_id')->nullable();
            $table->bigInteger('address_type_id')->nullable();
            $table->string('country_code', 2)->nullable();
            $table->string('country_name', 200)->nullable();
            $table->string('region', 200)->nullable();
            $table->string('city', 200)->nullable();
            $table->string('street', 200)->nullable();
            $table->string('house', 200)->nullable();
            $table->string('office', 200)->nullable();
            $table->unique(['organization_id', 'address_type_id']);
            $table->timestamps();

            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('address_type_id')->references('id')->on('address_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('organization_addresses');
    }
}
