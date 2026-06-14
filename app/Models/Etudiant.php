<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\AcademicYearScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Etudiant extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'classe_id',
        'filiere_id',
        'annee_academique_id',
        'matricule',
        'date_naissance',
        'telephone',
        'adresse'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function professeur()
{
    return $this->belongsTo(Professeur::class);
}

}
