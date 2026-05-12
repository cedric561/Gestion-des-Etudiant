<?php

namespace App\Models\Traits;

use App\Models\AnneeAcademique;

trait AcademicYearScope
{
    protected static function bootAcademicYearScope()
    {
        static::addGlobalScope('academicYear', function ($query) {
            $activeYear = AnneeAcademique::where('active', true)->first();

            if ($activeYear) {
                $query->where('annee_academique_id', $activeYear->id);
            }
        });
    }
}
