@if(auth()->check())
<div class="flex items-center gap-4">
    <!-- Sélecteur Année -->
    <form action="{{ route('admin.annee.active') }}" method="POST" class="flex items-center gap-2">
        @csrf
        <span class="text-sm font-medium text-gray-700">Année :</span>
        <select name="annee_id" onchange="this.form.submit()"
                class="bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            @foreach(\App\Models\AnneeAcademique::orderBy('libelle', 'desc')->get() as $annee)
                <option value="{{ $annee->id }}" {{ $annee->active ? 'selected' : '' }}>
                    {{ $annee->libelle }} {{ $annee->active ? '● Active' : '' }}
                </option>
            @endforeach
        </select>
    </form>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

    <!-- Profil + Déconnexion -->
    <div class="flex items-center gap-3 pl-6 border-l">
        <div class="text-right">
            <p class="font-semibold text-gray-800">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
        </div>

        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
            {{ substr(auth()->user()->name, 0, 1) }}
        </div>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="text-red-600 hover:text-red-700 text-sm font-medium flex items-center gap-1">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </div>
</div>


@endif
