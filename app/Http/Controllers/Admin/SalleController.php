<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SallesImport;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index()
    {
        $salles = Salle::latest()->paginate(15);
        return view('admin.salles.index', compact('salles'));
    }

    public function create()
    {
        return view('admin.salles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:salles',
            'capacite' => 'required|integer|min:1',
        ]);

        Salle::create($request->all());

        return redirect()->route('admin.salles.index')
                         ->with('success', 'Salle créée avec succès.');
    }
    
    public function edit(Salle $salle)
    {
        return view('admin.salles.edit', compact('salle'));
    }



    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:salles,nom,' . $salle->id,
            'capacite' => 'required|integer|min:1',
        ]);

        $salle->update($request->all());

        return redirect()->route('admin.salles.index')
                         ->with('success', 'Salle mise à jour avec succès.');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();

        return redirect()->route('admin.salles.index')
                         ->with('success', 'Salle supprimée avec succès.');
    }



     public function importForm()
    {
        return view('admin.salles.import');
    }

    /**
     * Traiter le fichier importé
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls|max:10240',
        ]);

        Excel::import(new SallesImport, $request->file('file'));

        return redirect()->route('admin.salles.index')
                         ->with('success', 'Importation des salles terminée avec succès !');
    }
}
