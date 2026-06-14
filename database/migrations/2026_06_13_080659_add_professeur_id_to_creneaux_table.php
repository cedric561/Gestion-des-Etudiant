<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('creneaux', function (Blueprint $table) {
            if (!Schema::hasColumn('creneaux', 'professeur_id')) {
                $table->foreignId('professeur_id')
                      ->nullable()
                      ->constrained('professeurs')
                      ->onDelete('cascade')
                      ->after('matiere_id');
            }
        });
    }

    public function down()
    {
        Schema::table('creneaux', function (Blueprint $table) {
            $table->dropForeign(['professeur_id']);
            $table->dropColumn('professeur_id');
        });
    }
};
