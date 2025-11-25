<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * Only these fields may be filled using methods like create() or update().
     * This protects against mass-assignment vulnerabilities.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden when serializing the model
     * (e.g., to arrays or JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
    public function isAdmin():bool{
        return \DB::table('admins')->where('user_id',$this->user_id)->exists();
    }


    
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'related_to', 'user_id', 'project_id')
            ->withPivot('user_role', 'is_favorite');
    }

    /**
     * Resolve the public URL for this user's profile picture.
     */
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
