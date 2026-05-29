{{-- HEADER --}}
<thead class="bg-gray-50 border-b border-gray-100">

    <tr>

        <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
            Date
        </th>

        <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
            Étudiant
        </th>

        <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
            Matière
        </th>

        <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
            Type
        </th>

        <th class="px-5 py-4 text-center text-xs font-semibold uppercase text-gray-500">
            Note
        </th>

        {{-- ACTIONS --}}
        <th class="px-5 py-4 text-center text-xs font-semibold uppercase text-gray-500">
            Actions
        </th>

    </tr>

</thead>

{{-- BODY --}}
<tbody class="divide-y divide-gray-100">

    @foreach($notes as $note)

        <tr class="hover:bg-blue-50/30 transition duration-200">

            {{-- DATE --}}
            <td class="px-5 py-4 text-sm text-gray-500">
                {{ $note->created_at->format('d/m/Y H:i') }}
            </td>

            {{-- ETUDIANT --}}
            <td class="px-5 py-4 text-sm font-medium text-gray-800">
                {{ $note->etudiant->user->name ?? '—' }}
            </td>

            {{-- MATIERE --}}
            <td class="px-5 py-4 text-sm text-gray-700">
                {{ $note->cours->matiere->nom ?? '—' }}
            </td>

            {{-- TYPE --}}
            <td class="px-5 py-4 text-sm text-gray-600">
                {{ $note->type }}
            </td>

            {{-- NOTE --}}
            <td class="px-5 py-4 text-center">

                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                    {{ $note->note >= 10
                        ? 'bg-green-50 text-green-600'
                        : 'bg-red-50 text-red-600' }}">

                    {{ number_format($note->note, 2) }}/20

                </span>

            </td>

            {{-- ACTIONS --}}
            <td class="px-5 py-4">

                <div class="flex items-center justify-center gap-2">

                    {{-- MODIFIER {{ route('admin.notes.edit', $note->id) }} --}}
                    <a href=""
                       class="w-10 h-10 rounded-xl bg-blue-50 hover:bg-blue-100
                              text-blue-600 flex items-center justify-center
                              transition duration-200">

                        <i class="bi bi-pencil-square text-lg"></i>

                    </a>

                    {{-- SUPPRIMER   {{ route('admin.notes.destroy', $note->id) }}--}}
                    <form action=""
                          method="POST"
                          onsubmit="return confirm('Supprimer cette note ?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="w-10 h-10 rounded-xl bg-red-50 hover:bg-red-100
                                       text-red-600 flex items-center justify-center
                                       transition duration-200">

                            <i class="bi bi-trash3 text-lg"></i>

                        </button>

                    </form>

                </div>

            </td>

        </tr>

    @endforeach

</tbody>
