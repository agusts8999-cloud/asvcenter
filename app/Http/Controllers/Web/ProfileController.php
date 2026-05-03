<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ActivityLogService;
use App\Services\UserAvatarService;
use App\Support\ActivityActions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('settings.profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request, UserAvatarService $avatars, ActivityLogService $activityLog): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (! empty($validated['name'])) {
            $user->name = trim((string) $validated['name']);
        }

        if ($request->hasFile('avatar')) {
            try {
                $path = $avatars->storeFromUploadedFile($request->file('avatar'));
            } catch (RuntimeException) {
                throw ValidationException::withMessages([
                    'avatar' => [__('settings.profile.avatar_process_failed')],
                ]);
            }
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $user->avatar_path = $path;
        }

        $user->save();

        $activityLog->log($user->id, ActivityActions::PROFILE_UPDATED, __('activity.profile_updated'));

        return back()->with('status', __('settings.profile_saved'));
    }
}
