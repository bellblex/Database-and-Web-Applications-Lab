<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';
    public $timestamps  = false;

    protected $fillable = ['username', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /** Check if this is an admin */
    public function isAdmin(): bool
    {
        return DB::table('admins')->where('user_id', $this->user_id)->exists();
    }

    /** The projects this user belongs to */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'related_to', 'user_id', 'project_id')
            ->withPivot('user_role', 'is_favorite');
    }

    /** Resolve user's profile picture */
    public function profilePictureUrl(): string
    {
        $path = DB::table('regular_user')
            ->where('user_id', $this->user_id)
            ->value('profile_pic');

        if ($path && filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::url($path);
        }

        if ($path && file_exists(public_path($path))) {
            return asset($path);
        }

        if ($path) {
            $imagesPath = 'images/' . ltrim($path, '/');
            if (file_exists(public_path($imagesPath))) {
                return asset($imagesPath);
            }
        }

        return asset('images/default-profile.svg');
    }
}

