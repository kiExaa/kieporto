<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        $experiences = Experience::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.experiences.index', compact('experiences'));
    }

    public function create(): View
    {
        $experience = new Experience(['status' => 'published', 'sort_order' => 0]);

        return view('admin.experiences.create', compact('experience'));
    }

    public function store(ExperienceRequest $request): RedirectResponse
    {
        Experience::create($this->payload($request));

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(ExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $experience->update($this->payload($request));

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus.');
    }

    private function payload(ExperienceRequest $request): array
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}