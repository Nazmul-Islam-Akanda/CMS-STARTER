<?php

namespace App\Http\Controllers;

use App\Rules\MediaUrl;
use App\Services\FileStorageService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected FileStorageService $fileStorageService
    ) {}

    public function show(Request $request): View
    {
        $user = $request->user()->load('roles');

        return view('profile.show', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'remove_image' => ['nullable', 'boolean'],
            'image_url' => ['nullable', new MediaUrl('image', $user->image)],
        ], [], ['image_url' => 'profile image']);

        $oldImage = $user->image;

        if ($request->filled('image_url')) {
            $user->image = $request->input('image_url');
        } elseif ($request->boolean('remove_image')) {
            $user->image = null;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        if ($oldImage && $oldImage !== $user->image) {
            $this->fileStorageService->deleteUnlessMedia($oldImage);
        }

        Toastr::success('Your profile has been updated.');

        return back();
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($validated['current_password'], $request->user()->password)) {
            Toastr::error('The current password is incorrect.');

            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ], 'passwordUpdate');
        }

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->regenerate();
        Toastr::success('Your password has been changed.');

        return back();
    }
}
