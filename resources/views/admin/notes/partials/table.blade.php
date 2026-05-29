@if($notes->count() > 0)

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b border-gray-100">

                    <tr>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Étudiant
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Matière
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Professeur
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Type
                        </th>

                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Note
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Date
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach($notes as $note)

                        <tr class="hover:bg-blue-50/30 transition">

                            {{-- ETUDIANT --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-blue-100
                                                flex items-center justify-center
                                                text-blue-600 font-semibold text-sm">

                                        {{ strtoupper(substr($note->etudiant->user->name ?? 'E', 0, 1)) }}

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $note->etudiant->user->name ?? '—' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Étudiant
                                        </p>
                                    </div>

                                </div>

                            </td>

                            {{-- MATIERE --}}
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center px-3 py-1
                                             rounded-full bg-blue-50
                                             text-blue-700 text-xs font-medium">

                                    {{ $note->cours->matiere->nom ?? '—' }}

                                </span>

                            </td>

                            {{-- PROF --}}
                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $note->cours->professeur->user->name ?? '—' }}
                            </td>

                            {{-- TYPE --}}
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center px-3 py-1
                                             rounded-full bg-gray-100
                                             text-gray-700 text-xs font-medium">

                                    {{ $note->type }}

                                </span>

                            </td>

                            {{-- NOTE --}}
                            <td class="px-5 py-4 text-center">

                                <span class="inline-flex items-center justify-center
                                             min-w-[70px] px-3 py-1.5 rounded-xl
                                             text-sm font-bold
                                             {{ $note->note >= 10
                                                ? 'bg-green-50 text-green-700'
                                                : 'bg-red-50 text-red-700' }}">

                                    {{ $note->note }}/20

                                </span>

                            </td>

                            {{-- DATE --}}
                            <td class="px-5 py-4 text-sm text-gray-500">
                                {{ $note->created_at->format('d/m/Y') }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@else

    {{-- EMPTY STATE --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm py-16">

        <div class="flex flex-col items-center justify-center text-center">

            <div class="w-16 h-16 rounded-full bg-blue-50
                        flex items-center justify-center mb-4">

                <i class="fas fa-file-alt text-2xl text-blue-500"></i>

            </div>

            <h3 class="text-lg font-semibold text-gray-700 mb-2">
                Aucune note disponible
            </h3>

            <p class="text-sm text-gray-500 max-w-md">
                Aucune note n'a encore été enregistrée pour ce semestre.
            </p>

        </div>

    </div>

@endif
