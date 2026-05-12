<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\AcademicYearScope;


class Cours extends Model
{
        use AcademicYearScope;

    protected $fillable = [
        'matiere_id',
        'professeur_id',
        'classe_id',
        'salle_id',
        'annee_academique_id'
    ];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function emploisDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
