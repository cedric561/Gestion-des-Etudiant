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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
        $table->foreignId('cours_id')->constrained()->onDelete('cascade');
        $table->string('titre');
        $table->string('type');           // Devoir, Contrôle, Examen, TP, Projet...
        $table->date('date_evaluation')->nullable();
        $table->string('semestre');       // Semestre 1 ou Semestre 2
        $table->decimal('coefficient', 4, 2)->default(1);
        $table->boolean('is_published')->default(false);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
