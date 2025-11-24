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

    /** users in project */
    public function users()
    {
        return $this->belongsToMany(User::class, 'related_to', 'project_id', 'user_id')
            ->withPivot('user_role', 'is_favorite');
    }

    /** tasks in project */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_id', 'project_id');
    }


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

    /** Count members */
    public function teamCount()
    {
        return $this->users()->count();
    }

    /** Get the first 3 members */
    public function topMembers(int $limit = 3)
    {
        return $this->sortedMembers()->take($limit);
    }

    /** check if a user belongs to project */
    public function hasMember(int $userId): bool
    {
        return $this->users()->where('users.user_id', $userId)->exists();
    }

    /** progress of the project */
    public function progress(): int
    {
        $total = $this->tasks()->count();
        $done  = $this->tasks()->where('status', 'Done')->count();
        return $total ? round(($done / $total) * 100) : 0;
    }

    public function computeSummary()
    {
        $tasks = $this->tasks()
            ->orderBy('created_at')
            ->get(['status', 'created_at', 'due_at']);

        $total = $tasks->count();
        $done  = $tasks->where('status', 'Done')->count();
        $active = $tasks->where('status', '!=', 'Done')->count();

        return [
            'tasks_total'   => $total,
            'tasks_done'    => $done,
            'tasks_active'  => $active,
            'progress'      => $total ? round(($done / $total) * 100) : 0,
            'tasks_ratio'   => "$done/$total",
            'start_date'    => $tasks->min('created_at')?->format('M d, Y'),
            'due_date'      => $tasks->max('due_at')?->format('M d, Y'),
            'team_count'    => $this->teamCount(),
        ];
    }
}
