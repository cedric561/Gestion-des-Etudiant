@if(auth()->check())
<div class="flex items-center justify-between gap-4 p-4 bg-white rounded-2xl shadow-sm border border-gray-100">

    <!-- SELECT ANNÉE -->
    <details class="relative w-72 group">

        <!-- INPUT -->
        <summary class="list-none cursor-pointer w-full flex items-center justify-between
                        bg-white border border-gray-300 px-5 py-3 rounded-2xl
                        hover:border-blue-400 focus:ring-4 focus:ring-blue-100
                        transition-all duration-200">

            <span class="font-medium text-gray-700 truncate">
                {{ \App\Models\AnneeAcademique::where('active', true)->value('libelle') ?? 'Sélectionner une année' }}
            </span>

            <i class="bi bi-chevron-down text-gray-500 transition-transform duration-200
                      group-open:rotate-180"></i>
        </summary>

        <!-- DROPDOWN -->
        <div class="absolute left-0 mt-3 w-full bg-white rounded-2xl shadow-2xl
                    border border-gray-100 z-50 overflow-hidden">

            <div class="max-h-72 overflow-y-auto py-1">

                @foreach(\App\Models\AnneeAcademique::orderBy('libelle', 'desc')->get() as $annee)

                    <form action="{{ route('admin.annee.active') }}" method="POST" class="w-full">
                        @csrf

                        <input type="hidden" name="annee_id" value="{{ $annee->id }}">

                        <button type="submit"
                                class="w-full flex items-center justify-between px-5 py-4 text-left
                                       hover:bg-blue-50 transition-colors duration-150">

                            <div class="flex-1">
                                <p class="font-medium text-gray-800">
                                    {{ $annee->libelle }}
                                </p>
                            </div>

                            @if($annee->active)
                                <span class="px-3 py-1 text-xs font-semibold
                                             bg-green-100 text-green-700 rounded-xl">
                                    Active
                                </span>
                            @endif

                        </button>
                    </form>

                @endforeach

            </div>
        </div>

    </details>
<style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
    </style>

    <!-- PROFIL -->
    <div class="flex items-center gap-3">
        <div class="text-right leading-tight hidden sm:block">
            <p class="font-playfair text-xl font-bold   ">
                {{ auth()->user()->name }}
            </p>

            <p class="text-xs text-gray-500 capitalize">
                {{ auth()->user()->role }}
            </p>
        </div>

        <div class="w-10 h-10 flex items-center justify-center rounded-full
                    bg-indigo-600 text-white font-bold shadow">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
    </div>

</div>
@endif
