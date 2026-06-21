<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Creneau extends Model
{
    protected $table = 'creneaux';

    protected $fillable = [
        'emploi_du_temps_id',
        'matiere_id',
        'professeur_id',
        'salle_id',
        'jour',
        'heure_debut',
        'heure_fin',
    ];

    public function emploiDuTemps()
    {
        return $this->belongsTo(EmploiDuTemps::class, 'emploi_du_temps_id');
    }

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
}
