<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('emplois_du_temps', function (Blueprint $table) {
            $table->foreignId('matiere_id')->nullable()->change();
            $table->string('jour')->nullable()->change();
            $table->time('heure_debut')->nullable()->change();
            $table->time('heure_fin')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('emplois_du_temps', function (Blueprint $table) {
            $table->foreignId('matiere_id')->nullable(false)->change();
            $table->string('jour')->nullable(false)->change();
            $table->time('heure_debut')->nullable(false)->change();
            $table->time('heure_fin')->nullable(false)->change();
        });
    }
};
