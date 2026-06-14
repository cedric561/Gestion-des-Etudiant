<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Classe extends Model
{
     use HasFactory;
    protected $fillable = ['nom', 'niveau', 'filiere_id', 'annee_academique_id'];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
    // Emplois du temps de cette classe
public function emploisDuTemps()
{
    return $this->hasMany(EmploiDuTemps::class);
}

// L'emploi du temps actuellement actif
public function emploiActif()
{
    return $this->hasOne(EmploiDuTemps::class)
                ->where('is_active', true);
}




}
