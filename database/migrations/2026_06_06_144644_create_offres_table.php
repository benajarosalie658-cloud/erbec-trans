<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->string('lieu');
            $table->string('type_contrat'); // CDI, CDD, Stage, Freelance
            $table->date('date_limite');
            $table->json('competences_requises')->nullable();
            $table->json('qualifications')->nullable();
            $table->foreignId('recruteur_id')->constrained('users')->onDelete('cascade');
            $table->enum('statut', ['active', 'fermee', 'expiree'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};