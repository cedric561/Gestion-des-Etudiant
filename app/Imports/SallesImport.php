<?php

namespace App\Imports;

use App\Models\Salle;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;

class SallesImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $imported = 0;
        $skipped = 0;

        // 🔹 Détection automatique de la ligne d’en-tête
        $headerIndex = null;
        foreach ($rows as $i => $row) {
            $values = array_map('strtolower', $row->toArray());
            if (in_array('nom', $values) && (in_array('capacité', $values) || in_array('capacite', $values))) {
                $headerIndex = $i;
                break;
            }
        }

        if ($headerIndex === null) {
            throw new \Exception("Impossible de trouver les en-têtes NOM/CAPACITÉ");
        }

        $headerRow = $rows[$headerIndex]->toArray();

        // 🔹 Détection des colonnes
        $colNom      = $this->findColumn($headerRow, ['nom','nom salle','salle']);
        $colCapacite = $this->findColumn($headerRow, ['capacité','capacite','capacity']);

        Log::info("Colonnes détectées : NOM=$colNom, CAPACITÉ=$colCapacite");

        // 🔹 Parcours des lignes après l’en-tête
        foreach ($rows->skip($headerIndex + 1) as $row) {
            try {
                $nomSalle = trim($row[$colNom] ?? '');
                $capacite = intval($row[$colCapacite] ?? 0);

                if (empty($nomSalle) || $capacite <= 0) {
                    $skipped++;
                    continue;
                }

                // Vérifier si la salle existe déjà
                if (Salle::where('nom', $nomSalle)->exists()) {
                    $skipped++;
                    continue;
                }

                // Création de la salle
                Salle::create([
                    'nom'       => $nomSalle,
                    'capacite'  => $capacite,
                ]);

                $imported++;
            } catch (\Exception $e) {
                Log::error("Erreur import salle : " . $e->getMessage());
            }
        }

        session()->flash('success', "$imported salles importées avec succès ! ($skipped ignorées car déjà existantes)");
    }

    private function findColumn(array $headerRow, array $possibleNames)
    {
        foreach ($possibleNames as $name) {
            $index = array_search(strtoupper($name), array_map('strtoupper', $headerRow));
            if ($index !== false) {
                return $index;
            }
        }
        return null;
    }
}
