@if($notes->count() > 0)
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left">Date</th>
                    <th class="px-6 py-4 text-left">Étudiant</th>
                    <th class="px-6 py-4 text-left">Matière</th>
                    <th class="px-6 py-4 text-left">Type</th>
                    <th class="px-6 py-4 text-center">Note</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($notes as $note)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-500">
                        {{ $note->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 font-medium">
                        {{ $note->etudiant->user->name ?? '—' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $note->cours->matiere->nom ?? '—' }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $note->type }}
                    </td>
                    <td class="px-6 py-4 text-center font-bold text-lg 
                        {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($note->note, 2) }}/20
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="bg-white rounded-2xl shadow p-12 text-center">
        <p class="text-gray-500">Aucune note enregistrée pour ce semestre.</p>
    </div>
@endif