<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $skills = Skill::orderByDesc('level')->orderBy('name')->get();

        return view('skills.index', compact('skills'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:skills,name'],
            'level' => ['required', 'integer', 'between:0,100'],
        ]);

        Skill::create($validated);

        Cache::forget('portfolio.skills');

        return redirect()->route('skills.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill): View
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:skills,name,'.$skill->id],
            'level' => ['required', 'integer', 'between:0,100'],
        ]);

        $skill->update($validated);

        Cache::forget('portfolio.skills');

        return redirect()->route('skills.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        Cache::forget('portfolio.skills');

        return redirect()->route('skills.index')
            ->with('success', 'Skill berhasil dihapus.');
    }
}
