<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entretiens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidature_id')->constrained('candidatures')->onDelete('cascade');
            $table->datetime('date_entretien');
            $table->string('lieu')->nullable();
            $table->enum('type', ['presentiel', 'visio', 'telephone'])->default('presentiel');
            $table->text('notes')->nullable();
            $table->enum('statut', ['planifie', 'termine', 'annule'])->default('planifie');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entretiens');
    }
};