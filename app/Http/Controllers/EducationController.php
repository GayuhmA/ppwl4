<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(): View
    {
        $educations = Education::orderBy('sort_order')->orderByDesc('id')->get();

        return view('educations.index', compact('educations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEducation($request);

        Education::create($validated);
        Cache::forget('portfolio.educations');

        return redirect()->route('educations.index')
            ->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    public function edit(Education $education): View
    {
        return view('educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $validated = $this->validateEducation($request);

        $education->update($validated);
        Cache::forget('portfolio.educations');

        return redirect()->route('educations.index')
            ->with('success', 'Pendidikan berhasil diperbarui.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();
        Cache::forget('portfolio.educations');

        return redirect()->route('educations.index')
            ->with('success', 'Pendidikan berhasil dihapus.');
    }

    private function validateEducation(Request $request): array
    {
        $validated = $request->validate([
            'institution' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}

