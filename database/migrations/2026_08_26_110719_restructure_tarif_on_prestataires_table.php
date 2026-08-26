<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('prestataires', function (Blueprint $table) {
            $table->unsignedInteger('tarif_montant')->nullable()->after('tarif_journalier');
            $table->enum('tarif_periode', ['JOURNALIER', 'MENSUEL'])->default('JOURNALIER')->after('tarif_montant');
        });

        DB::table('prestataires')->update([
            'tarif_montant' => DB::raw('tarif_journalier'),
        ]);

        Schema::table('prestataires', function (Blueprint $table) {
            $table->dropColumn('tarif_journalier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestataires', function (Blueprint $table) {
            $table->unsignedInteger('tarif_journalier')->nullable()->after('experience_annees');
        });

        DB::table('prestataires')->update([
            'tarif_journalier' => DB::raw('tarif_montant'),
        ]);

        Schema::table('prestataires', function (Blueprint $table) {
            $table->dropColumn(['tarif_montant', 'tarif_periode']);
        });
    }
};
