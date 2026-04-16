<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with('building')
            ->orderBy('building_id')
            ->orderBy('name')
            ->paginate(20);

        return view('rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        $buildings = Building::orderBy('name')->get();

        return view('rooms.create', compact('buildings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms')->where(function ($query) use ($request) {
                    return $query->where('building_id', $request->building_id);
                }),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'name.unique' => 'Такой кабинет уже существует в выбранном корпусе.',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Кабинет успешно добавлен.');
    }

    public function edit(Room $room): View
    {
        $buildings = Building::orderBy('name')->get();

        return view('rooms.edit', compact('room', 'buildings'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms')
                    ->where(function ($query) use ($request) {
                        return $query->where('building_id', $request->building_id);
                    })
                    ->ignore($room->id),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'name.unique' => 'Такой кабинет уже существует в выбранном корпусе.',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Кабинет успешно обновлён.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Кабинет удалён.');
    }
}
