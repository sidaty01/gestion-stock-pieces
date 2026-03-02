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
        Schema::create('pieces', function (Blueprint $table) {
            $table->id();
            
            // Informations d'identification
            $table->string('nom');
            $table->string('code_interne')->unique();
            $table->string('categorie');
            $table->string('type');
            $table->string('marque');
            $table->string('numero_serie_fabricant')->nullable();
            
            // AJOUTS : Prix et Fournisseur
            $table->decimal('prix', 10, 2)->default(0.00); // Ex: 1234.50
            $table->string('fournisseur')->nullable();
            
            // Détails techniques et visuels
            $table->text('description_technique')->nullable();
            $table->string('photo')->nullable();
            
            // Gestion de stock
            $table->integer('quantite_stock')->default(0);
            $table->integer('seuil_minimum')->default(5);
            
            // Emplacement physique
            $table->string('magasin')->nullable();
            $table->string('allee')->nullable();
            $table->string('etagere')->nullable();
            $table->string('niveau')->nullable();
            
            // État et suivi
            $table->enum('statut', ['actif', 'obsolete'])->default('actif');
            $table->date('date_ajout')->useCurrent(); // Utilise la date du jour par défaut
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pieces');
    }
};