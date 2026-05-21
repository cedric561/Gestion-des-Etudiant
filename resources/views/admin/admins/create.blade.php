@extends('layouts.admin')

@section('title', 'Créer un Administrateur - MonEcole')

@section('admin-content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-3xl shadow-xl p-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Créer un nouvel Administrateur</h2>

        <form method="POST" action="{{ route('admin.admins.store') }}">
            @csrf

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-5 py-4 rounded-2xl mb-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                           required autofocus>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                    <input type="password" name="password"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                           required minlength="8">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                           required>
                </div>
            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-2xl font-semibold text-lg transition">
                    Créer l'Administrateur
                </button>
                <a href="{{ route('admin.admins.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium text-lg transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
