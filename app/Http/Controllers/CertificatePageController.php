<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Support\SiteData;
use Illuminate\View\View;

class CertificatePageController extends Controller
{
    public function index(): View
    {
        $common = SiteData::common();
        $certificates = Certificate::published()->ordered()->orderByDesc('id')->get();

        return view('site.pages.certificates', array_merge(
            $common,
            SiteData::meta($common['profile'], 'Certificates'),
            compact('certificates')
        ));
    }
}