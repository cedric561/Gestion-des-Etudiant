<?php

namespace App\Imports;

use App\Models\Classe;
use App\Models\Filiere;
use App\Models\AnneeAcademique;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;

class ClassesImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // 🔹 Récupérer ou créer une année académique active
        $anneeActive = AnneeAcademique::where('active', true)->first();
        if (!$anneeActive) {
            $anneeActive = AnneeAcademique::firstOrCreate(
                ['annee' => date('Y')],
                ['active' => true]
            );
        }

        $imported = 0;
        $skipped = 0;

        // 🔹 Détection automatique de la ligne d’en-tête
        $headerIndex = null;
        foreach ($rows as $i => $row) {
            $values = array_map('strtolower', $row->toArray());
            if (in_array('nom', $values) && in_array('niveau', $values) && in_array('filiere', $values)) {
                $headerIndex = $i;
                break;
            }
        }

        if ($headerIndex === null) {
            throw new \Exception("Impossible de trouver les en-têtes NOM/NIVEAU/FILIERE");
        }

        $headerRow = $rows[$headerIndex];
        $colNom     = array_search('NOM', $headerRow->toArray());
        $colNiveau  = array_search('NIVEAU', $headerRow->toArray());
        $colFiliere = array_search('FILIERE', $headerRow->toArray());

        Log::info("Colonnes détectées : NOM=$colNom, NIVEAU=$colNiveau, FILIERE=$colFiliere");

        // 🔹 Parcours des lignes après l’en-tête
        foreach ($rows->skip($headerIndex + 1) as $row) {
            $nomClasse  = trim($row[$colNom] ?? '');
            $niveau     = trim($row[$colNiveau] ?? '');
            $filiereNom = trim($row[$colFiliere] ?? '');

            if (empty($nomClasse) || empty($niveau) || empty($filiereNom)) {
                $skipped++;
                continue;
            }

            // Créer la filière si elle n'existe pas
            $filiere = Filiere::firstOrCreate(['nom' => $filiereNom]);

            // Vérifier si la classe existe déjà
            if (Classe::where('nom', $nomClasse)->exists()) {
                $skipped++;
                continue;
            }

            // Création de la classe
            Classe::create([
                'nom'                 => $nomClasse,
                'niveau'              => $niveau,
                'filiere_id'          => $filiere->id,
                'annee_academique_id' => $anneeActive->id,
            ]);

            $imported++;
        }

        session()->flash('success', "$imported classes importées avec succès ! ($skipped ignorées)");
    }
}
