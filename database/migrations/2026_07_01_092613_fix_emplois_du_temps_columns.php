<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('emplois_du_temps', function (Blueprint $table) {
        if (!Schema::hasColumn('emplois_du_temps', 'titre')) {
            $table->string('titre')->nullable()->after('classe_id');
        }
        if (!Schema::hasColumn('emplois_du_temps', 'description')) {
            $table->text('description')->nullable()->after('date');
        }
        if (!Schema::hasColumn('emplois_du_temps', 'date')) {
            $table->date('date')->nullable()->after('titre');
        }
    });
}

public function down()
{
    Schema::table('emplois_du_temps', function (Blueprint $table) {
        $table->dropColumn(['titre', 'description', 'date']);
    });
}

};
