<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'etudiant_id',
        'cours_id',           // Gardé pour compatibilité
        'evaluation_id',      // ← Nouveau
        'type',
        'note',
        'semestre',
        'annee_academique_id',
        'commentaire'
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }

    // Nouvelle relation
    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }
}
