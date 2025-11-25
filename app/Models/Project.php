<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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

    // -------------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------------

    /** Users belonging to the project */
    public function users()
    {
        return $this->belongsToMany(User::class, 'related_to', 'project_id', 'user_id')
            ->withPivot('user_role', 'is_favorite');
    }

    /** Tasks of the project */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id', 'project_id');
    }

    // -------------------------------------------------------------
    // MODEL HELPERS — previously in controller
    // -------------------------------------------------------------

    /** Returns the user role for a given user ID */
    public function roleOf(int $userId): ?string
    {
        return $this->users()
            ->where('users.user_id', $userId)
            ->first()
            ?->pivot
            ?->user_role;
    }

    /** Whether a project has a specific member */
    public function hasMember(int $userId): bool
    {
        return $this->users()->where('users.user_id', $userId)->exists();
    }

    /** Normalize and sort project members (coordinator first) */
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
            ->sortBy(fn($m) => $m->role_normalized === 'coordinator' ? 0 : 2)
            ->values();
    }

    /** First N members (default = 3) */
    public function topMembers(int $limit = 3)
    {
        return $this->sortedMembers()->take($limit);
    }

    /** Count team members */
    public function teamCount()
    {
        return $this->users()->count();
    }

    /** Compute project summary (progress, ratio, dates) */
    public function computeSummary()
    {
        $tasks = $this->tasks()
            ->orderBy('created_at')
            ->get(['status', 'created_at']);

        $total = $tasks->count();
        $done  = $tasks->where('status', 'Done')->count();

        return [
            'tasks_total'   => $total,
            'tasks_done'    => $done,
            'tasks_active'  => $tasks->where('status', '!=', 'Done')->count(),
            'progress'      => $total ? round(($done / $total) * 100) : 0,
            'tasks_ratio'   => "$done/$total",
            'start_date'    => $tasks->min('created_at')?->format('M d, Y'),
            'team_count'    => $this->teamCount(),
        ];
    }
    
    public function emailToProjectUserId(?string $email): ?int
    {
        if (!$email) return null;

        return DB::table('users')
            ->join('related_to', 'related_to.user_id', '=', 'users.user_id')
            ->where('users.email', $email)
            ->where('related_to.project_id', $this->project_id)
            ->value('users.user_id');
    }

}
