<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $people = Person::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('people.index', compact('people', 'search'));
    }

    public function create(): View
    {
        return view('people.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        Person::create($validated);

        return redirect()
            ->route('people.index')
            ->with('success', 'Сотрудник успешно добавлен.');
    }

    public function show(Person $person): View
    {
        $person->load([
            'materialResponsibleEquipments',
        ]);

        return view('people.show', compact('person'));
    }

    public function edit(Person $person): View
    {
        return view('people.edit', compact('person'));
    }

    public function update(Request $request, Person $person): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $person->update($validated);

        return redirect()
            ->route('people.index')
            ->with('success', 'Сотрудник успешно обновлён.');
    }

    public function destroy(Person $person): RedirectResponse
    {
        $person->delete();

        return redirect()
            ->route('people.index')
            ->with('success', 'Сотрудник удалён.');
    }
}
