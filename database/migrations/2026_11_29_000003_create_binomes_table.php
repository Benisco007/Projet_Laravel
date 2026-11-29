<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('binomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant1_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('etudiant2_id')->constrained('users')->onDelete('cascade');
            $table->string('annee_academique'); // ex: 2023-2024
            $table->timestamps();

            $table->unique(['etudiant1_id', 'etudiant2_id', 'annee_academique']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('binomes');
    }
};
