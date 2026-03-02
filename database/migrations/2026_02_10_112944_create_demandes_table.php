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
    Schema::create('demandes', function (Blueprint $table) {
        $table->id();
        // Lien avec la pièce
        $table->foreignId('piece_id')->constrained('pieces')->onDelete('cascade');
        
        // Acteurs
        $table->string('demandeur_nom'); // La personne qui demande
        $table->string('livreur_nom')->nullable(); // Le livreur qui récupère
        
        // Détails
        $table->integer('quantite_demandee');
        $table->text('motif_utilisation')->nullable();
        
        // Suivi du flux
        // en_attente = vient d'être créée
        // validee = le supérieur a signé
        // livree = le magasinier a donné la pièce (stock déduit)
        // refusee = demande rejetée
        $table->enum('statut', ['en_attente', 'validee', 'livree', 'refusee'])->default('en_attente');
        
        $table->timestamp('date_signature_superieur')->nullable();
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
