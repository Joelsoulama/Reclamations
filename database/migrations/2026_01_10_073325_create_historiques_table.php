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
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained()->onDelete('cascade');
            $table->enum('ancien_statut', ['recevable', 'non_recevable', 'en_cours', 'validee', 'rejetee', 'annulee'])->nullable();
            $table->enum('nouveau_statut', ['recevable', 'non_recevable', 'en_cours', 'validee', 'rejetee', 'annulee']);
            $table->text('commentaire')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historiques');
    }
};
