<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'profile' => $request->user()->profile
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // update data user (bawaan Breeze)
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // ✅ HANDLE UPLOAD FOTO
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profiles', 'public');
        } else {
            $path = $user->profile->photo ?? null;
        }

        // ✅ UPDATE PROFILE
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $request->input('name'),
                'position' => $request->input('position'),
                'bio' => $request->input('bio'),
                'skills' => $request->input('skills'),
                'github' => $request->input('github'),
                'linkedin' => $request->input('linkedin'),
                'photo' => $path, // 🔥 ini yang penting
            ]
        );

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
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
}
