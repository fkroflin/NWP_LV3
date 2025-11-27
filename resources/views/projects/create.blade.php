<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Kreiraj projekt</h1>

        <form method="POST" action="{{ route('projects.store') }}">
            @csrf

            <label>Naziv projekta</label>
            <input type="text" name="naziv_projekta" class="border p-2 w-full">

            <label>Opis</label>
            <textarea name="opis_projekta" class="border p-2 w-full"></textarea>

            <label>Cijena</label>
            <input type="number" step="0.01" name="cijena_projekta" class="border p-2 w-full">

            <label>Datum početka</label>
            <input type="date" name="datum_pocetka" class="border p-2 w-full">

            <label>Datum završetka</label>
            <input type="date" name="datum_zavrsetka" class="border p-2 w-full">

            <label>Članovi</label>
            <select name="clanovi[]" multiple class="border p-2 w-full">
                @foreach($users as $u)
                    @if($u->id !== auth()->id())
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endif
                @endforeach
            </select>

            <button class="bg-blue-600 text-white px-4 py-2 rounded mt-4">Spremi</button>
        </form>
    </div>
</x-app-layout>