<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto">

        <a href="{{ route('projects.create') }}" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">
            + Novi projekt
        </a>

        <div class="grid grid-cols-2 gap-6">

            <div class="bg-white p-6 shadow rounded">
                <h3 class="font-semibold mb-3">Projekti koje vodim</h3>

                @forelse($mojiProjekti as $p)
                    <div class="border-b py-2">
                        <strong>{{ $p->naziv_projekta }}</strong><br>
                        <a href="{{ route('projects.edit', $p) }}" class="text-blue-600">Uredi</a>
                    </div>
                @empty
                    <p>Još nemaš projekata.</p>
                @endforelse
            </div>

            <div class="bg-white p-6 shadow rounded">
                <h3 class="font-semibold mb-3">Projekti na kojima sam član</h3>

                @forelse($clanSamProjekti as $p)
                    <div class="border-b py-2">
                        <strong>{{ $p->naziv_projekta }}</strong><br>
                        <a href="{{ route('projects.edit', $p) }}" class="text-blue-600">Otvori</a>
                    </div>
                @empty
                    <p>Nisi član ni jednog projekta.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>