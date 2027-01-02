<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\WorldCategory;
use App\Support\SiteData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $common = SiteData::common();

        $educations  = Education::published()->ordered()->orderByDesc('start_year')->get();
        $experiences = Experience::published()->ordered()->orderByDesc('id')->get();
        $skillGroups = Skill::published()->ordered()->orderBy('category')->get()->groupBy('category');

        // Projects: yang dicentang Featured; kalau belum ada, tampilkan 3 project pertama
        $projectCount = Project::published()->count();
        $featuredProjects = Project::published()->featured()->ordered()->orderBy('title')->get();
        if ($featuredProjects->isEmpty()) {
            $featuredProjects = Project::published()->ordered()->orderBy('title')->limit(3)->get();
        }

        // Certificates: sama, kalau belum ada yang Featured tampilkan 4 sertifikat pertama
        $certificateCount = Certificate::published()->count();
        $certificates = Certificate::published()->featured()->ordered()->orderByDesc('id')->get();
        if ($certificates->isEmpty()) {
            $certificates = Certificate::published()->ordered()->orderByDesc('id')->limit(4)->get();
        }

        // My World: kategori yang punya item Published
        $worldCategories = WorldCategory::published()->ordered()->orderBy('name')
            ->whereHas('items', fn ($q) => $q->published())
            ->get();

        return view('home', array_merge(
            $common,
            SiteData::meta($common['profile']),
            compact(
                'educations', 'experiences', 'skillGroups',
                'projectCount', 'featuredProjects', 'certificateCount', 'certificates',
                'worldCategories'
            )
        ));
    }
}