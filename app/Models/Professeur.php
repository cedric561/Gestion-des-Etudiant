<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Professeur extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'specialite',
        'telephone',
        'adresse'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
