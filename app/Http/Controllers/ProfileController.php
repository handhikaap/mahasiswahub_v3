<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function upload(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ], [
            'avatar.required' => 'Pilih file gambar terlebih dahulu.',
            'avatar.image'    => 'File harus berupa gambar.',
            'avatar.mimes'    => 'Format harus JPG, PNG, WebP, atau GIF.',
            'avatar.max'      => 'Ukuran maksimal 2MB.',
        ]);

        $user = Auth::user();

        // Hapus avatar lama jika bukan default
        if ($user->avatar && str_starts_with($user->avatar, 'storage/avatars/')) {
            $oldPath = str_replace('storage/', '', $user->avatar);
            Storage::disk('public')->delete($oldPath);
        }

        // Simpan file baru dengan nama unik
        $file     = $request->file('avatar');
        $ext      = $file->getClientOriginalExtension();
        $filename = 'avatar_' . $user->id . '_' . time() . '.' . $ext;
        $stored   = $file->storeAs('avatars', $filename, 'public');

        // Update kolom avatar di database
        $user->avatar = 'storage/' . $stored;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }
}
