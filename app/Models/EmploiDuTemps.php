<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    protected $table = 'emplois_du_temps';

    protected $fillable = [
        'classe_id',
        'titre',
        'date',
        'description',
        'is_active',
        'annee_academique_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function creneaux()
    {
        return $this->hasMany(Creneau::class);
    }

    public function cours()
{
    return $this->hasOne(Cours::class, 'id', 'cours_id'); // si tu as encore un lien cours_id
}

}
