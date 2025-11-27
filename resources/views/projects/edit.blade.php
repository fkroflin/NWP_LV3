<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Uredi projekt') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @csrf
                    @method('PUT')

                    @if(auth()->id() === $project->voditelj_id)

                        <div class="mb-4">
                            <label class="block font-medium">Naziv projekta</label>
                            <input type="text" name="naziv_projekta" class="w-full border rounded p-2"
                                value="{{ old('naziv_projekta', $project->naziv_projekta) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Opis projekta</label>
                            <textarea name="opis_projekta"
                                class="w-full border rounded p-2">{{ old('opis_projekta', $project->opis_projekta) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Cijena projekta</label>
                            <input type="number" step="0.01" name="cijena_projekta" class="w-full border rounded p-2"
                                value="{{ old('cijena_projekta', $project->cijena_projekta) }}">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Datum početka</label>
                            <input type="date" name="datum_pocetka" class="w-full border rounded p-2"
                                value="{{ old('datum_pocetka', $project->datum_pocetka) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Datum završetka</label>
                            <input type="date" name="datum_zavrsetka" class="w-full border rounded p-2"
                                value="{{ old('datum_zavrsetka', $project->datum_zavrsetka) }}">
                        </div>

                    @endif

                    @if(auth()->id() === $project->voditelj_id || $project->clanovi->contains(auth()->id()))
                        <div class="mb-4">
                            <label class="block font-medium">Obavljeni poslovi</label>
                            <textarea name="obavljeni_poslovi" class="w-full border rounded p-2">
                                    {{ old('obavljeni_poslovi', $project->obavljeni_poslovi) }}
                                </textarea>
                        </div>
                    @endif

                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Spremi promjene
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>