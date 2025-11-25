<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Project extends BaseModel
{
    protected $table = 'project';
    protected $primaryKey = 'project_id';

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

    public function users()
    {
        return $this->belongsToMany(User::class, 'related_to', 'project_id', 'user_id')
            ->withPivot('user_role', 'is_favorite');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id', 'project_id');
    }

    // -------------------------------------------------------------
    // HELPERS — MOVED FROM CONTROLLER
    // -------------------------------------------------------------

    public function roleOf(int $userId): ?string
    {
        return $this->users()
            ->where('users.user_id', $userId)
            ->first()
            ?->pivot
            ?->user_role;
    }

    public function hasMember(int $userId): bool
    {
        return $this->users()->where('users.user_id', $userId)->exists();
    }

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

    public function topMembers(int $limit = 3)
    {
        return $this->sortedMembers()->take($limit);
    }

    public function teamCount()
    {
        return $this->users()->count();
    }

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
