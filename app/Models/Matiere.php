<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Matiere extends Model
{
    protected $fillable = ['nom', 'coefficient'];

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
