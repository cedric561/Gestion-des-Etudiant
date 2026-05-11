@extends('layouts.app')

@section('title', 'Connexion - EduGest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">EduGest</h1>
            <p class="text-gray-600 mt-2">Connectez-vous à votre espace</p>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 rounded-2xl px-5 py-4" required autofocus>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Mot de passe</label>
                <input type="password" name="password" class="w-full border border-gray-300 rounded-2xl px-5 py-4" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-medium text-lg">
                Se connecter
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">
                Pas encore de compte ? S'inscrire
            </a>
        </div>
    </div>
</div>
@endsection
