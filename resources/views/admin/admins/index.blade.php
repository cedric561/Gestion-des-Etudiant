@extends('layouts.admin')

@section('title', 'Gestion des Administrateurs - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Administrateurs</h1>
        <a href="{{ route('admin.admins.create') }}" class="bg-blue-600 text-white px-5 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Nouvel Administrateur
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-5 text-left">Nom</th>
                    <th class="px-6 py-5 text-left">Email</th>
                    <th class="px-6 py-5 text-left">Date de création</th>
                    <th class="px-6 py-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($admins as $admin)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $admin->name }}</td>
                    <td class="px-6 py-5 text-gray-600">{{ $admin->email }}</td>
                    <td class="px-6 py-5 text-gray-500">{{ $admin->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-5 text-right">
                        @if($admin->id !== auth()->id())

                            <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Voulez-vous vraiment supprimer cet administrateur ?')"
                                            class="text-red-600 hover:text-red-700 px-4">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                        @else
                            <span class="text-gray-400 text-sm">(Vous)</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-12 text-gray-500">
                        Aucun administrateur trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $admins->links() }}
    </div>
</div>
@endsection
