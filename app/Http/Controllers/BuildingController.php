<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(): View
    {
        $buildings = Building::withCount('rooms')
            ->orderBy('name')
            ->paginate(15);

        return view('buildings.index', compact('buildings'));
    }

    public function create(): View
    {
        return view('buildings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:buildings,name'],
        ]);

        Building::create($validated);

        return redirect()->route('buildings.index')
            ->with('success', 'Корпус успешно добавлен.');
    }

    public function edit(Building $building): View
    {
        return view('buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:buildings,name,' . $building->id],
        ]);

        $building->update($validated);

        return redirect()->route('buildings.index')
            ->with('success', 'Корпус успешно обновлён.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        $building->delete();

        return redirect()->route('buildings.index')
            ->with('success', 'Корпус удалён.');
    }
}
