<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SocialLinkRequest;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(): View
    {
        $links = SocialLink::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.social-links.index', compact('links'));
    }

    public function create(): View
    {
        $socialLink = new SocialLink(['status' => 'published', 'sort_order' => 0]);

        return view('admin.social-links.create', compact('socialLink'));
    }

    public function store(SocialLinkRequest $request): RedirectResponse
    {
        SocialLink::create($this->payload($request));

        return redirect()->route('admin.social-links.index')
            ->with('success', 'Social link berhasil ditambahkan.');
    }

    public function edit(SocialLink $socialLink): View
    {
        return view('admin.social-links.edit', compact('socialLink'));
    }

    public function update(SocialLinkRequest $request, SocialLink $socialLink): RedirectResponse
    {
        $socialLink->update($this->payload($request));

        return redirect()->route('admin.social-links.index')
            ->with('success', 'Social link berhasil diperbarui.');
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();

        return redirect()->route('admin.social-links.index')
            ->with('success', 'Social link berhasil dihapus.');
    }

    private function payload(SocialLinkRequest $request): array
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}