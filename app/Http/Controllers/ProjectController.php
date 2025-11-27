<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function create()
    {
        $users = User::all();
        return view('projects.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'naziv_projekta' => 'required|string|max:255',
            'opis_projekta' => 'nullable|string',
            'cijena_projekta' => 'nullable|numeric',
            'obavljeni_poslovi' => 'nullable|string',
            'datum_pocetka' => 'required|date',
            'datum_zavrsetka' => 'nullable|date',
            'clanovi' => 'array',
        ]);

        $project = Project::create([
            'naziv_projekta' => $validated['naziv_projekta'],
            'opis_projekta' => $validated['opis_projekta'] ?? null,
            'cijena_projekta' => $validated['cijena_projekta'] ?? null,
            'obavljeni_poslovi' => $validated['obavljeni_poslovi'] ?? null,
            'datum_pocetka' => $validated['datum_pocetka'],
            'datum_zavrsetka' => $validated['datum_zavrsetka'] ?? null,
            'voditelj_id' => auth()->id(),
        ]);

        if (!empty($validated['clanovi'])) {
            $project->clanovi()->attach($validated['clanovi']);
        }

        return redirect()->route('dashboard')->with('success', 'Projekt kreiran!');
    }

    public function edit(Project $project)
    {
        $users = User::all();
        return view('projects.edit', compact('project', 'users'));
    }

    public function update(Request $request, Project $project)
    {
        if (auth()->id() == $project->voditelj_id) {
            $project->update($request->only([
                'naziv_projekta',
                'opis_projekta',
                'cijena_projekta',
                'datum_pocetka',
                'datum_zavrsetka',
            ]));

            if ($request->has('clanovi')) {
                $project->clanovi()->syncWithoutDetaching($request->clanovi);
            }
        }

        if (
            auth()->id() == $project->voditelj_id ||
            $project->clanovi->contains(auth()->id())
        ) {
            $project->update([
                'obavljeni_poslovi' => $request->obavljeni_poslovi
            ]);
        }

        return back()->with('success', 'Promjene spremljene.');
    }
}
