<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Support\DurationHelper;
use App\Support\SessionStatsHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $ws = SessionStatsHelper::weeklyStats($userId);
        $totalCompleted = $ws['totalCompleted'];
        $totalTimeSeconds = $ws['totalTimeSeconds'];
        $completedThisWeek = $ws['completedThisWeek'];
        $averageDurationSeconds = SessionStatsHelper::averageDuration($userId);

        $lastWorkout = SessionStatsHelper::lastSession($userId);

        $user = Auth::user();
        $userName = $user->name;
        $userEmail = $user->email;
        $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));

        return view('pages.profile', [
            'active'                    => 'profile',
            'userName'                  => $userName,
            'userEmail'                 => $userEmail,
            'userInitial'               => $userInitial,
            'totalCompleted'            => $totalCompleted,
            'totalTimeFormatted'        => DurationHelper::format($totalTimeSeconds),
            'averageDurationFormatted'  => DurationHelper::format($averageDurationSeconds),
            'completedThisWeek'         => $completedThisWeek,
            'lastWorkout'               => $lastWorkout,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = Auth::user();

        $user->name = $request->validated('name');
        $user->email = $request->validated('email');
        $user->save();

        return back()->with('status', 'profile-updated');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('avatar');

        if (! $file || ! $file->isValid()) {
            return back()->withErrors([
                'avatar' => 'Falha no upload do arquivo.',
            ]);
        }

        $user = Auth::user();
        $oldAvatar = $user->avatar;

        $path = $file->store('avatars/' . $user->id, 'public');

        if (! $path || ! Storage::disk('public')->exists($path)) {
            return back()->withErrors([
                'avatar' => 'Não foi possível salvar o arquivo.',
            ]);
        }

        $user->avatar = $path;
        $user->save();

        $this->deleteAvatarFile($oldAvatar);

        return back()->with('status', 'avatar-updated');
    }

    public function destroyAvatar(): RedirectResponse
    {
        $user = Auth::user();
        $oldAvatar = $user->avatar;

        $user->avatar = null;
        $user->save();

        $this->deleteAvatarFile($oldAvatar);

        return back()->with('status', 'avatar-removed');
    }

    private function deleteAvatarFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
