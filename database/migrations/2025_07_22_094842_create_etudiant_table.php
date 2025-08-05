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
         Schema::create("etudiants", function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained()->onDelete("cascade"); // Lien vers la table users
            $table->string("major")->nullable(); // Majeure/Filière
            $table->string("level")->nullable(); // Niveau/Filière
            $table->integer("current_semester")->default(1);
            $table->date("enrollment_date")->default(now()); // Date d'inscription
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiant');
    }
};



