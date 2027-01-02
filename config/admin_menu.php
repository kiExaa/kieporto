<?php

use App\Models\Certificate;
use App\Models\Document;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\WorldCategory;
use App\Models\WorldItem;

return [
    ['label' => 'Profile',          'route' => 'admin.profile.edit',          'model' => Profile::class],
    ['label' => 'Education',        'route' => 'admin.educations.index',      'model' => Education::class],
    ['label' => 'Experience',       'route' => 'admin.experiences.index',     'model' => Experience::class],
    ['label' => 'Skills',           'route' => 'admin.skills.index',          'model' => Skill::class],
    ['label' => 'Projects',         'route' => 'admin.projects.index',        'model' => Project::class],
    ['label' => 'Certificates',     'route' => 'admin.certificates.index',    'model' => Certificate::class],
    ['label' => 'Documents',        'route' => 'admin.documents.index',       'model' => Document::class],
    ['label' => 'World Categories', 'route' => 'admin.world-categories.index','model' => WorldCategory::class],
    ['label' => 'World Items',      'route' => 'admin.world-items.index',     'model' => WorldItem::class],
    ['label' => 'Social Links',     'route' => 'admin.social-links.index',    'model' => SocialLink::class],
    ['label' => 'Settings',         'route' => 'admin.settings.edit',         'model' => Setting::class],
];