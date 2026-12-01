<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $categorySlug = $request->query('category');

        $projects = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%")
                       ->orWhere('short_description', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug, function ($query, $slug) {
                $query->whereHas('category', function ($cq) use ($slug) {
                    $cq->where('slug', $slug);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        return new ProjectResource($project->load(['category', 'technologies']));
    }
}

