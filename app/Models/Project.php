<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'project';
    protected $primaryKey = 'project_id';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'is_archived',
        'created_at',
        'notification_id',
    ];

    /** USERS IN THE PROJECT */
    public function users()
    {
        return $this->belongsToMany(User::class, 'related_to', 'project_id', 'user_id')
            ->withPivot('user_role', 'is_favorite');
    }

    /** TASKS IN THE PROJECT */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id', 'project_id');
    }

    /* ----------------------------------------------------
     *  MEMBERS HELPERS
     * ----------------------------------------------------*/

    /** Normalize and sort project members */
    public function sortedMembers()
    {
        return $this->users()
            ->get()
            ->map(function ($member) {
                $member->role_normalized =
                    $member->pivot->user_role === 'coordinator'
                        ? 'coordinator'
                        : 'member';
                return $member;
            })
            ->sortBy(function ($member) {
                return match ($member->role_normalized) {
                    'coordinator' => 0,
                    default        => 2,
                };
            })
            ->values();
    }

    /** Count all members */
    public function teamCount()
    {
        return $this->users()->count();
    }

    /** Get the TOP members */
    public function topMembers(int $limit = 3)
    {
        return $this->sortedMembers()->take($limit);
    }

    /** Check if a user belongs to this project */
    public function hasMember(int $userId): bool
    {
        return $this->users()->where('users.user_id', $userId)->exists();
    }

    /** % Progress of the project */
    public function progress(): int
    {
        $total = $this->tasks()->count();
        $done  = $this->tasks()->where('status', 'Done')->count();
        return $total ? round(($done / $total) * 100) : 0;
    }
}
