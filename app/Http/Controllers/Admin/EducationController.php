<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EducationRequest;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(): View
    {
        $educations = Education::orderBy('sort_order')->orderByDesc('start_year')->get();

        return view('admin.educations.index', compact('educations'));
    }

    public function create(): View
    {
        // Objek kosong dengan nilai awal, supaya form create dan edit bisa memakai form yang sama
        $education = new Education(['status' => 'published', 'sort_order' => 0]);

        return view('admin.educations.create', compact('education'));
    }

    public function store(EducationRequest $request): RedirectResponse
    {
        Education::create($this->payload($request));

        return redirect()->route('admin.educations.index')
            ->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    public function edit(Education $education): View
    {
        return view('admin.educations.edit', compact('education'));
    }

    public function update(EducationRequest $request, Education $education): RedirectResponse
    {
        $education->update($this->payload($request));

        return redirect()->route('admin.educations.index')
            ->with('success', 'Pendidikan berhasil diperbarui.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return redirect()->route('admin.educations.index')
            ->with('success', 'Pendidikan berhasil dihapus.');
    }

    private function payload(EducationRequest $request): array
    {
        $data = $request->validated();
        // Kolom sort_order tidak boleh NULL di database, jadi isi 0 kalau form dikosongkan
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}