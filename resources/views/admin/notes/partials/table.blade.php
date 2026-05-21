@if($notes->count() > 0)
    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left">Étudiant</th>
                    <th class="px-6 py-4 text-left">Matière</th>
                    <th class="px-6 py-4 text-left">Professeur</th>
                    <th class="px-6 py-4 text-left">Type</th>
                    <th class="px-6 py-4 text-center">Note</th>
                    <th class="px-6 py-4 text-left">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($notes as $note)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $note->etudiant->user->name ?? '—' }}</td>
                    <td class="px-6 py-4">{{ $note->cours->matiere->nom ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $note->cours->professeur->user->name ?? '—' }}</td>
                    <td class="px-6 py-4">{{ $note->type }}</td>
                    <td class="px-6 py-4 text-center font-bold text-lg {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $note->note }}/20
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $note->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="bg-white rounded-3xl shadow p-12 text-center text-gray-500">
        Aucune note enregistrée pour ce semestre.
    </div>
@endif