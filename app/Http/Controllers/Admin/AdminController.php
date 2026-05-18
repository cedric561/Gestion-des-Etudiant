<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')
                      ->latest()
                      ->paginate(10);
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::beginTransaction();
        try {
            $admin = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'admin',
            ]);

            DB::commit();

            return redirect()->route('admin.admins.index')
                             ->with('success', 'Nouvel administrateur créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la création.']);
        }
    }

    public function destroy($id)
{
    $user = User::findOrFail($id);

    if ($user->role === 'admin') {
        $adminCount = User::where('role', 'admin')->count();
        if ($adminCount <= 1) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas supprimer le dernier administrateur.']);
        }
    }

    if ($user->id === auth()->id()) {
        return back()->withErrors(['error' => 'Vous ne pouvez pas supprimer votre propre compte.']);
    }

    $user->delete();

    return back()->with('success', 'Administrateur supprimé avec succès.');
}
}
