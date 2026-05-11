@extends('layouts.app')

@section('title', 'Inscription - EduGest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12">
    <div class="max-w-lg w-full bg-white rounded-3xl shadow-2xl p-10">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-800">EduGest</h1>
            <p class="text-gray-600 mt-3">Créer un nouveau compte</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                    <input type="text" name="name"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required autofocus>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
                    <input type="email" name="email"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                    <input type="password" name="password"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required minlength="8">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                </div>
            </div>

            <button type="submit"
                    class="w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold text-lg transition">
                Créer mon compte
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                Vous avez déjà un compte ? Se connecter
            </a>
        </div>
    </div>
</div>
@endsection
