<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TechnologyController extends Controller
{
    public function index(): View
    {
        $technologies = Technology::withCount('projects')->orderBy('name')->get();

        return view('technologies.index', compact('technologies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:technologies,name'],
        ]);

        Technology::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('technologies.index')
            ->with('success', 'Technology berhasil ditambahkan.');
    }

    public function edit(Technology $technology): View
    {
        return view('technologies.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:technologies,name,'.$technology->id],
        ]);

        $technology->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('technologies.index')
            ->with('success', 'Technology berhasil diperbarui.');
    }

    public function destroy(Technology $technology): RedirectResponse
    {
        $technology->delete();

        return redirect()->route('technologies.index')
            ->with('success', 'Technology berhasil dihapus.');
    }
}

