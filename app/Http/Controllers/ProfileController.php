<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ImageOptimizer;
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
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Profile photo (avatar) upload / replace karo.
     * Sirf jpg/png/webp, zyada se zyada 10MB (mobile ki aam photo 2MB se
     * bari hoti hai; server use 400x400 par chhota kar deta hai).
     * Purani photo delete ho jati hai.
     */
    public function updateAvatar(Request $request, ImageOptimizer $optimizer): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,bmp,gif', 'max:10240'],
        ], [
            'avatar.required' => 'Pehle photo chunen, phir Photo Save Karen dabayen.',
            'avatar.image' => 'Ye file photo nahi hai. JPG, PNG ya WebP photo chunen.',
            'avatar.mimes' => 'Sirf JPG, PNG, WebP, BMP ya GIF photo lag sakti hai. Agar photo HEIC hai to pehle use JPG mein badal lein.',
            'avatar.max' => 'Photo 10MB se bari hai. Is se chhoti photo chunen.',
        ]);

        $user = $request->user();

        $optimizer->delete($user->avatar);
        $user->avatar = $optimizer->storeAvatar($request->file('avatar'));
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }

    /**
     * Profile photo hata do — wapas initials wala circle dikhega.
     */
    public function destroyAvatar(Request $request, ImageOptimizer $optimizer): RedirectResponse
    {
        $user = $request->user();

        $optimizer->delete($user->avatar);
        $user->avatar = null;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'avatar-removed');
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

        app(ImageOptimizer::class)->delete($user->avatar);

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
