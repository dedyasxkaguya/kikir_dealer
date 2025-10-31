<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->integer("id_number");
            $table->integer("date_of_birth");
            $table->string('job');
            $table->integer("wage");
            $table->integer("card_number");
            $table->string("card_name");
            $table->string('kondisi')->default("pending");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment');
    }
};
