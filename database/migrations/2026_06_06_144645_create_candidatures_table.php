<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offre_id')->constrained('offres')->onDelete('cascade');
            $table->foreignId('candidat_id')->constrained('users')->onDelete('cascade');
            $table->string('nom_complet');
            $table->string('email');
            $table->string('telephone');
            $table->text('lettre_motivation');
            $table->string('cv_path');
            $table->json('experiences')->nullable();
            $table->json('formations')->nullable();
            $table->enum('statut', ['reçue', 'en_cours', 'entretien', 'acceptée', 'refusée'])->default('reçue');
            $table->datetime('date_entretien')->nullable();
            $table->text('commentaire_recruteur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};