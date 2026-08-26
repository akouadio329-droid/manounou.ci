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
        Schema::create('prestataires', function (Blueprint $table) {
            $table->id();

            $table->string('nom');
            $table->string('prenoms');
            $table->string('telephone');

            $table->enum('type_service', ['NOUNOU', 'SERVANTE']);

            $table->string('ville');
            $table->string('quartier')->nullable();

            $table->unsignedInteger('experience_annees')->default(0);
            $table->unsignedInteger('tarif_journalier');

            $table->text('description')->nullable();

            $table->boolean('disponible')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestataires');
    }
};
