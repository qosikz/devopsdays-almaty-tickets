<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLegalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('legal', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('legal_company_name', 200);
            $table->string('legal_adress', 200);
            $table->string('legal_bin', 200)->nullable();
            $table->string('legal_iik', 20)->nullable();
            $table->string('legal_bank', 200)->unique()->nullable();
            $table->string('legal_bik', 200)->nullable();
            $table->string('legal_ticket_count', 200)->nullable();
            $table->string('legal_email', 200)->nullable();
            $table->string('status', 200)->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('legal');
    }
}
