<?php

namespace App\Models;
use App\Models\Traits\AcademicYearScope;
use Illuminate\Database\Eloquent\Model;


class EmploiDuTemps extends Model
{

    protected $table = 'emplois_du_temps';

    protected $fillable = [
        'cours_id',
        'jour',
        'heure_debut',
        'heure_fin'
    ];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
}
