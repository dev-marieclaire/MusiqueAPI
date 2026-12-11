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
        Schema::create('oeuvres', function (Blueprint $table)
        {
            $table->id();
            $table->string('title')->nullable();
            $table->string('genre')->nullable();
            $table->string('work_number')->nullable();
            $table->string('musical_key')->nullable();
            $table->string('ensemble');
            $table->string('catalogue_acronym')->default("Op.");
            $table->unsignedInteger('catalogue_number');
            $table->unsignedInteger('catalogue_subnumber')->nullable();

            // Llaves foráneas para los compositores.
            $table->foreignId('composer_id')
                    ->constrained('composers')
                    ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oeuvres');
    }
};
