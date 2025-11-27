<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil korisnika') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Projekti koje vodim</h3>

                @if($projekti_voditelj->count())
                    <ul>
                        @foreach($projekti_voditelj as $p)
                            <li class="border-b py-3">
                                <strong>{{ $p->naziv_projekta }}</strong><br>
                                <span class="text-gray-600">{{ $p->opis_projekta }}</span>

                                <br>

                                <a href="{{ route('projects.edit', $p) }}" class="text-blue-600 text-sm hover:underline">
                                    Uredi projekt
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>Još niste otvorili nijedan projekt.</p>
                @endif
            </div>

            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Projekti na kojima sam član</h3>

                @if($projekti_clan->count())
                    <ul>
                        @foreach($projekti_clan as $p)
                            <li class="border-b py-3">
                                <strong>{{ $p->naziv_projekta }}</strong><br>
                                <span class="text-gray-600">{{ $p->opis_projekta }}</span>

                                <br>

                                <a href="{{ route('projects.edit', $p) }}" class="text-blue-600 text-sm hover:underline">
                                    Otvori projekt
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>Niste član nijednog projekta.</p>
                @endif
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>