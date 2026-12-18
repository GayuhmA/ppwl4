<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const PORTFOLIO_CACHE_KEYS = [
        'portfolio.featured',
        'portfolio.skills',
        'portfolio.categories',
        'portfolio.experiences',
        'portfolio.educations',
    ];

    public function index()
    {
        $cacheStatuses = [];
        foreach (self::PORTFOLIO_CACHE_KEYS as $key) {
            $cacheStatuses[$key] = Cache::has($key);
        }

        return view('dashboard', [
            'totalProjects' => Project::count(),
            'totalCategories' => Category::count(),
            'totalTechnologies' => \App\Models\Technology::count(),
            'newestProject' => Project::latest()->value('title') ?? 'Belum ada item',
            'publishedProjects' => Project::where('status', 'published')->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),
            'projectsWithThumbnail' => Project::whereNotNull('thumbnail')->count(),
            'totalGalleryImages' => ProjectImage::count(),
            'topSkill' => Skill::orderByDesc('level')->orderBy('name')->first(),
            'categories' => Category::withCount('projects')->orderBy('name')->get(),
            'latestProjects' => Project::with(['category'])->withCount('images')->latest()->take(5)->get(),
            'totalMessages' => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),
            'cacheStatuses' => $cacheStatuses,
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache(Request $request): RedirectResponse
    {
        $key = $request->input('key');

        if (is_string($key) && in_array($key, self::PORTFOLIO_CACHE_KEYS, true)) {
            Cache::forget($key);

            return back()->with('success', "Cache {$key} berhasil dibersihkan.");
        }

        foreach (self::PORTFOLIO_CACHE_KEYS as $cacheKey) {
            Cache::forget($cacheKey);
        }

        return back()->with('success', 'Semua cache portfolio berhasil dibersihkan.');
    }
}
