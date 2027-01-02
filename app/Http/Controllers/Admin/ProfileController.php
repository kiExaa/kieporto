<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Models\Profile;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function edit(): View
    {
        // Hanya ada satu profil untuk seluruh website, siapa pun admin yang mengedit
        $profile = Profile::first() ?? new Profile();

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(ProfileRequest $request, ImageUploader $uploader): RedirectResponse
    {
        $profile = Profile::first() ?? new Profile(['user_id' => $request->user()->id]);

        $data = $request->safe()->except(['profile_image', 'about_image']);

        // Folder dan lebar maksimal tiap foto
        $images = ['profile_image' => 'profile', 'about_image' => 'about'];

        $stored = [];
        $current = null;

        try {
            foreach ($images as $field => $folder) {
                if ($request->hasFile($field)) {
                    $current = $field;
                    $stored[$field] = $uploader->store($request->file($field), $folder, 1200);
                }
            }
        } catch (RuntimeException $e) {
            // Jika gagal di tengah jalan, buang file baru yang sudah sempat tersimpan
            foreach ($stored as $path) {
                $uploader->delete($path);
            }

            return back()->withErrors([$current => $e->getMessage()])->withInput();
        }

        $oldPaths = [];
        foreach ($stored as $field => $path) {
            $oldPaths[] = $profile->{$field};
            $data[$field] = $path;
        }

        $profile->fill($data)->save();

        // File lama dihapus setelah data baru berhasil tersimpan
        foreach ($oldPaths as $oldPath) {
            $uploader->delete($oldPath);
        }

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil berhasil disimpan.');
    }
}