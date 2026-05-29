@extends('layouts.admin')

@section('title', 'Gestion des Administrateurs - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Administrateurs
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Gestion des comptes administrateurs
            </p>
        </div>

        <a href="{{ route('admin.admins.create') }}"
           class="h-11 px-5 bg-blue-600 hover:bg-blue-700
                  text-white rounded-xl flex items-center gap-2
                  text-sm font-medium shadow-sm transition">

            <i class="fas fa-plus text-xs"></i>
            Nouvel Administrateur

        </a>

    </div>

    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="mb-5 px-4 py-3 rounded-xl
                    bg-green-50 border border-green-200
                    text-green-700 text-sm flex items-center gap-2">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif

    {{-- TABLE --}}
    <div class="bg-white border border-gray-100
                rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b border-gray-100">

                    <tr>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Nom
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Email
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Création
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($admins as $admin)

                        <tr class="hover:bg-blue-50/30 transition">

                            {{-- NOM --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-blue-100
                                                flex items-center justify-center text-blue-600">

                                        <i class="fas fa-user-shield text-sm"></i>

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $admin->name }}
                                        </p>

                                        @if($admin->id === auth()->id())
                                            <span class="text-xs text-blue-600 font-medium">
                                                Vous
                                            </span>
                                        @endif
                                    </div>

                                </div>

                            </td>

                            {{-- EMAIL --}}
                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $admin->email }}
                            </td>

                            {{-- DATE --}}
                            <td class="px-5 py-4 text-sm text-gray-500">
                                {{ $admin->created_at->format('d/m/Y H:i') }}
                            </td>

                            {{-- ACTIONS (VISIBLES) --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end items-center gap-2">

                                    @if($admin->id !== auth()->id())

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.admins.destroy', $admin) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Voulez-vous vraiment supprimer cet administrateur ?')"
                                                    class="w-9 h-9 rounded-lg border border-gray-200
                                                           flex items-center justify-center
                                                           text-red-600 hover:bg-red-50 transition"
                                                    title="Supprimer">

                                                <i class="fas fa-trash text-sm"></i>

                                            </button>

                                        </form>

                                    @else

                                        <span class="text-xs text-gray-400">
                                            Compte actif
                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="py-16 text-center">

                                <div class="flex flex-col items-center text-gray-400">

                                    <div class="w-16 h-16 rounded-full bg-blue-50
                                                flex items-center justify-center mb-4">

                                        <i class="fas fa-user-shield text-2xl text-blue-500"></i>

                                    </div>

                                    <p class="text-sm text-gray-500">
                                        Aucun administrateur trouvé
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-5">
        {{ $admins->links() }}
    </div>

</div>
@endsection
