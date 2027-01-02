<?php

namespace App\Support;

use App\Models\Certificate;
use App\Models\Document;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\WorldCategory;
use Illuminate\Support\Str;

class SiteData
{
    // Data yang dipakai semua halaman publik (header, footer, menu)
    public static function common(): array
    {
        $profile = Profile::first();
        $documents = Document::published()->get()->keyBy('type');

        // Menu hanya memuat section yang benar-benar punya isi
        $nav = collect([
            ['id' => 'about',        'label' => 'About',        'show' => filled($profile?->about) || filled($profile?->about_image)],
            ['id' => 'education',    'label' => 'Education',    'show' => Education::published()->exists()],
            ['id' => 'experience',   'label' => 'Experience',   'show' => Experience::published()->exists()],
            ['id' => 'skills',       'label' => 'Skills',       'show' => Skill::published()->exists()],
            ['id' => 'projects',     'label' => 'Projects',     'show' => Project::published()->exists()],
            ['id' => 'certificates', 'label' => 'Certificates', 'show' => Certificate::published()->exists()],
            ['id' => 'contact',      'label' => 'Contact',      'show' => true],
        ])->where('show', true)->values()->all();

        return [
            'profile'     => $profile,
            'socialLinks' => SocialLink::published()->ordered()->orderBy('id')->get(),
            'cv'          => $documents->get('cv'),
            'resume'      => $documents->get('riwayat_hidup'),
            'nav'         => $nav,
            // My World hanya tampil kalau ada kategori Published yang punya item Published
            'hasWorld'    => WorldCategory::published()->whereHas('items', fn ($q) => $q->published())->exists(),
        ];
    }

    // SEO: judul, deskripsi, dan gambar untuk Google serta pratinjau link
    public static function meta(?Profile $profile, ?string $page = null, ?string $description = null, ?string $image = null): array
    {
        $name = $profile?->full_name ?: config('app.name');
        $role = $profile?->professional_title;

        $title = $page ? "{$page} | {$name}" : ($role ? "{$name} - {$role}" : $name);

        $text = $description ?: ($profile?->short_bio ?: $profile?->about);
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));

        return [
            'metaTitle'       => $title,
            'metaDescription' => $text !== ''
                ? Str::limit($text, 155)
                : 'Portfolio ' . $name . ($role ? ', ' . $role . '.' : '.'),
            'metaImage'       => $image ?: $profile?->profile_image_url,
        ];
    }
}