<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        $experiences = Experience::orderBy('sort_order')->orderByDesc('id')->get();

        return view('experiences.index', compact('experiences'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateExperience($request);

        Experience::create($validated);
        Cache::forget('portfolio.experiences');

        return redirect()->route('experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience): View
    {
        return view('experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $validated = $this->validateExperience($request);

        $experience->update($validated);
        Cache::forget('portfolio.experiences');

        return redirect()->route('experiences.index')
            ->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();
        Cache::forget('portfolio.experiences');

        return redirect()->route('experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus.');
    }

    private function validateExperience(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}

