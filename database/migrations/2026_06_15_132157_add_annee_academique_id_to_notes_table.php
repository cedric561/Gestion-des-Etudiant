<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notes', function (Blueprint $table) {
            if (!Schema::hasColumn('notes', 'annee_academique_id')) {
                $table->foreignId('annee_academique_id')
                      ->nullable()
                      ->constrained('annee_academiques')
                      ->onDelete('set null')
                      ->after('semestre');
            }
        });
    }

    public function down()
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropForeign(['annee_academique_id']);
            $table->dropColumn('annee_academique_id');
        });
    }
};
