<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'cours_id',
        'titre',
        'professeur_id',
        'type',
        'date_evaluation',
        'semestre',
        'coefficient',
        'is_published'
    ];


protected $casts = [
    'date_evaluation' => 'date',
    'is_published'    => 'boolean',
];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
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
