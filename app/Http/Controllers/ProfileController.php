<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile.
     */
    public function show()
    {
        $user = $this->user();

        $profileRecord = DB::table('regular_user')
            ->where('user_id', $user->user_id)
            ->first();
        $draftKey = $this->profilePicDraftSessionKey($user->user_id);

        $draftProfilePic = session()->get($draftKey);
        if ($draftProfilePic && ! Storage::disk('public')->exists($draftProfilePic)) {
            session()->forget($draftKey);
            $draftProfilePic = null;
        }   

        $projectIds = DB::table('related_to')
            ->where('user_id', $user->user_id)
            ->pluck('project_id');

        if ($projectIds->isEmpty()) {
            $stats = [
                'projects' => 0,
                'completed_tasks' => 0,
                'active_tasks' => 0,
            ];
            $recentProjects = collect();
        } else {
            $stats = [
                'projects' => $projectIds->count(),
                'completed_tasks' => Task::whereIn('project_id', $projectIds)
                    ->where('status', 'Done')
                    ->count(),
                'active_tasks' => Task::whereIn('project_id', $projectIds)
                    ->where('status', '!=', 'Done')
                    ->count(),
            ];

            $recentProjects = DB::table('project')
                ->whereIn('project_id', $projectIds)
                ->orderByDesc('created_at')
                ->limit(3)
                ->get()
                ->map(function ($project) {
                    return [
                        'name' => $project->name,
                        'description' => $project->description,
                        'created_at' => $project->created_at
                            ? Carbon::parse($project->created_at)->format('d M Y')
                            : null,
                    ];
                });
        }

        $hasStoredProfilePic = ! empty(optional($profileRecord)->profile_pic);

        return view('pages.profile', [
            'user' => $user,
            'stats' => $stats,
            'recentProjects' => $recentProjects,
            'profilePicUrl' => $this->profilePictureUrl(optional($profileRecord)->profile_pic, $draftProfilePic),
            'hasPendingProfilePic' => (bool) $draftProfilePic,
            'defaultProfilePicUrl' => $this->profilePictureUrl(null),
            'canRemoveProfilePic' => $hasStoredProfilePic || (bool) $draftProfilePic,
        ]);
    }

    /**
     * Update the authenticated user's profile data.
     */
    public function update(Request $request)
    {
        $user = $this->user();
        $draftKey = $this->profilePicDraftSessionKey($user->user_id);
        $profileRecord = DB::table('regular_user')
            ->where('user_id', $user->user_id)
            ->first();
        $currentDraftPath = session()->get($draftKey);
        $removeProfilePic = $request->boolean('remove_profile_pic');

        $baseValidator = Validator::make($request->all(), [
            'username' => [
                'required',
                'string',
                'max:250',
                Rule::unique('users', 'username')->ignore($user->user_id, 'user_id'),
            ],
            'email' => [
                'required',
                'email',
                'max:250',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],
            'profile_pic' => [
                'nullable',
                'image',
                'max:2048',
            ],
            'remove_profile_pic' => ['nullable', 'boolean'],
        ]);

        $baseValidationPassed = $baseValidator->passes();

        if ($removeProfilePic && $currentDraftPath && Storage::disk('public')->exists($currentDraftPath)) {
            Storage::disk('public')->delete($currentDraftPath);
            session()->forget($draftKey);
            $currentDraftPath = null;
        }

        if (! $removeProfilePic && $request->hasFile('profile_pic') && ! $baseValidator->errors()->has('profile_pic')) {
            $currentDraftPath = $this->storeProfilePictureDraft(
                $request->file('profile_pic'),
                $currentDraftPath,
                $draftKey
            );
        }

        if (! $baseValidationPassed) {
            return redirect()
                ->back()
                ->withErrors($baseValidator)
                ->withInput();
        }

        $baseData = $baseValidator->validated();

        $user->username = $baseData['username'];
        $user->email = $baseData['email'];
        $user->save();

        $wantsPasswordChange = $request->filled('password') ||
            $request->filled('current_password') ||
            $request->filled('password_confirmation');

        if ($wantsPasswordChange) {
            $passwordValidator = Validator::make($request->all(), [
                'current_password' => ['required', 'current_password'],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[^\\w\\s]).+$/',
                    'confirmed',
                ],
            ]);

            if ($passwordValidator->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($passwordValidator)
                    ->withInput()
                    ->with('status', 'Algumas alterações foram guardadas, mas precisamos de rever a password.');
            }

            $user->password = Hash::make($request->password);
            $user->save();
        }

        if ($removeProfilePic) {
            session()->forget($draftKey);

            if ($currentDraftPath && Storage::disk('public')->exists($currentDraftPath)) {
                Storage::disk('public')->delete($currentDraftPath);
            }

            if ($profileRecord && $profileRecord->profile_pic && Storage::disk('public')->exists($profileRecord->profile_pic)) {
                Storage::disk('public')->delete($profileRecord->profile_pic);
            }

            DB::table('regular_user')->updateOrInsert(
                ['user_id' => $user->user_id],
                [
                    'profile_pic' => null,
                    'notification_id' => optional($profileRecord)->notification_id,
                ]
            );
        } elseif ($currentDraftPath && Storage::disk('public')->exists($currentDraftPath)) {
            $finalPath = $this->commitProfilePictureDraft($currentDraftPath);
            session()->forget($draftKey);

            DB::table('regular_user')->updateOrInsert(
                ['user_id' => $user->user_id],
                [
                    'profile_pic' => $finalPath,
                    'notification_id' => optional($profileRecord)->notification_id,
                ]
            );

            if ($profileRecord && $profileRecord->profile_pic && Storage::disk('public')->exists($profileRecord->profile_pic)) {
                Storage::disk('public')->delete($profileRecord->profile_pic);
            }

            $profileRecord = (object) [
                'profile_pic' => $finalPath,
                'notification_id' => optional($profileRecord)->notification_id,
            ];
        } elseif (! $profileRecord) {
            DB::table('regular_user')->insert([
                'user_id' => $user->user_id,
                'profile_pic' => null,
                'notification_id' => null,
            ]);
        }

        return redirect()
            ->route('profile')
            ->with('status', 'Perfil atualizado com sucesso.');
    }

    /**
     * Persist a temporary profile picture for later confirmation.
     */
    private function storeProfilePictureDraft(UploadedFile $file, ?string $existingDraftPath, string $draftKey): string
    {
        if ($existingDraftPath && Storage::disk('public')->exists($existingDraftPath)) {
            Storage::disk('public')->delete($existingDraftPath);
        }

        $path = $file->store('profile_pictures/drafts', 'public');
        session()->put($draftKey, $path);

        return $path;
    }

    /**
     * Move the draft picture into the final location.
     */
    private function commitProfilePictureDraft(string $draftPath): string
    {
        $extension = pathinfo($draftPath, PATHINFO_EXTENSION);
        $filename = 'profile_' . Str::uuid() . ($extension ? '.' . $extension : '');
        $finalPath = 'profile_pictures/' . $filename;

        Storage::disk('public')->makeDirectory('profile_pictures');
        Storage::disk('public')->move($draftPath, $finalPath);

        return $finalPath;
    }

    private function profilePicDraftSessionKey(int $userId): string
    {
        return 'profile_pic_draft_' . $userId;
    }

    /**
     * Resolve the public URL for the stored profile picture.
     */
    private function profilePictureUrl(?string $storedPath, ?string $draftPath = null): string
    {
        $fallback = asset('images/default-profile.svg');
        $path = $draftPath ?? $storedPath;

        if (empty($path)) {
            return $fallback;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::url($path);
        }

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        $imagesPath = 'images/' . ltrim($path, '/');
        if (file_exists(public_path($imagesPath))) {
            return asset($imagesPath);
        }

        return $fallback;
    }
}
