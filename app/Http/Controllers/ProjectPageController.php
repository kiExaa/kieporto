<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\SiteData;
use Illuminate\View\View;

class ProjectPageController extends Controller
{
    public function index(): View
    {
        $common = SiteData::common();
        $projects = Project::published()->ordered()->orderBy('title')->get();

        return view('site.pages.projects', array_merge(
            $common,
            SiteData::meta($common['profile'], 'Projects'),
            compact('projects')
        ));
    }

    public function show(string $slug): View
    {
        // Hanya project Published; Draft dan slug yang tidak ada menghasilkan 404
        $project = Project::published()->where('slug', $slug)->with('images')->firstOrFail();

        $common = SiteData::common();

        return view('site.pages.project', array_merge(
            $common,
            SiteData::meta(
                $common['profile'],
                $project->title,
                $project->short_description ?: $project->description,
                $project->cover_url
            ),
            compact('project')
        ));
    }
}