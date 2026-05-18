<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Matiere extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'coefficient'];

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
