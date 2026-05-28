@extends('layouts.admin')

@section('title', 'Créer un Administrateur - MonEcole')

@section('admin-content')

<div class="max-w-2xl mx-auto px-4 py-10">

    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">

        <!-- HEADER -->
        <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-white">

            <h2 class="text-2xl font-bold text-gray-800">
                Créer un Administrateur
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Ajoutez un nouveau compte administrateur au système
            </p>

        </div>

        <!-- CONTENT -->
        <div class="p-8">

            <!-- ERRORS -->
            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700
                            px-5 py-4 rounded-2xl">

                    <ul class="space-y-1 text-sm">
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <form method="POST" action="{{ route('admin.admins.store') }}">
                @csrf

                <div class="space-y-6">

                    <!-- NOM -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom complet
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               placeholder="Ex: Jean Dupont"
                               class="w-full rounded-2xl border border-gray-200 px-5 py-4
                                      text-gray-700
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100
                                      transition shadow-sm">
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="admin@ecole.com"
                               class="w-full rounded-2xl border border-gray-200 px-5 py-4
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100
                                      transition shadow-sm">
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Mot de passe
                        </label>

                        <input type="password"
                               name="password"
                               required
                               minlength="8"
                               placeholder="••••••••"
                               class="w-full rounded-2xl border border-gray-200 px-5 py-4
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100
                                      transition shadow-sm">
                    </div>

                    <!-- CONFIRM -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Confirmation du mot de passe
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               required
                               placeholder="••••••••"
                               class="w-full rounded-2xl border border-gray-200 px-5 py-4
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100
                                      transition shadow-sm">
                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="mt-10 flex flex-col sm:flex-row gap-4">

                    <button type="submit"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700
                                   text-white py-4 rounded-2xl
                                   font-semibold transition
                                   shadow-md hover:shadow-lg">

                        Créer l'administrateur

                    </button>

                    <a href="{{ route('admin.admins.index') }}"
                       class="flex-1 text-center border border-gray-200
                              hover:bg-gray-50 py-4 rounded-2xl
                              font-medium transition">

                        Annuler

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
