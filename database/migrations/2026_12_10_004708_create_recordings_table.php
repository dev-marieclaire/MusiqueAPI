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
        Schema::create('recordings', function (Blueprint $table)
        {
            $table->id();
            $table->string('interpreter');
            $table->unsignedInteger('recording_year');
            $table->string('record_label');
            $table->string('release_name');

            // Llaves foráneas para las grabaciones.
            $table->foreignId('oeuvre_id')
                    ->constrained('oeuvres')
                    ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recordings');
    }
};
