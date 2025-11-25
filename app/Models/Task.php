<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'task';
    protected $primaryKey = 'task_id';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'status',
        'priority',
        'effort',
        'nr_comment',
        'created_at',
        'completed_at',
        'due_at',
        'project_id',
        'task_responsible_id',
        'assignee_id',
    ];

    protected $casts = [
        'created_at'   => 'date',
        'completed_at' => 'date',
        'due_at'       => 'date',
        'nr_comment'   => 'integer',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'task_responsible_id', 'user_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id', 'user_id');
    }

    // ============================================================
    // AUTHORIZATION HELPERS
    // ============================================================

    /** Get user role inside this task's project */
    public function roleOf($userId)
    {
        return $this->project->roleOf($userId);
    }

    /** Can this user edit this task? */
    public function canBeEditedBy($user): bool
    {
        $role = $this->roleOf($user->user_id);

        return $role === 'coordinator'
            || $this->task_responsible_id == $user->user_id;
    }

    // ============================================================
    // REUSABLE QUERY HELPERS
    // ============================================================

    /**
     * Base query for tasks visible to a user inside a project.
     */
    public static function visibleTo($userId, $projectId)
    {
        return static::with(['responsible', 'assignee', 'project'])
            ->join('related_to', 'related_to.project_id', '=', 'task.project_id')
            ->where('related_to.user_id', $userId)
            ->where('task.project_id', $projectId)
            ->select('task.*');
    }

    /**
     * Apply name/description search filtering.
     */
    public function scopeSearch($query, $needle)
    {
        if (!$needle) return $query;

        $needle = strtolower($needle);

        return $query->where(function ($q) use ($needle) {
            $q->whereRaw('LOWER(task.name) LIKE ?', ["%$needle%"])
              ->orWhereRaw('LOWER(task.description) LIKE ?', ["%$needle%"]);
        });
    }

    // ============================================================
    // DATA FORMATTING HELPERS
    // ============================================================

    /** Format task specifically for project pages */
    public function toArrayForProject($user): array
    {
        $role = $this->roleOf($user->user_id);

        return [
            'id'          => $this->task_id,
            'name'        => $this->name,
            'description' => $this->description,
            'status'      => $this->status,
            'priority'    => $this->priority,

            'created_at'  => $this->created_at?->format('d M Y'),
            'due_at'      => $this->due_at?->format('d M Y'),
            'raw_due_at' => $this->due_at?->format('Y-m-d'),
            'completed_at'=> $this->completed_at?->format('d M Y'),  

            'project' => $this->project,   

            'responsible_name' => $this->responsible?->username,
            'assignee_name'    => $this->assignee?->username,

            'task_responsible_id' => $this->task_responsible_id,
            'assignee_id'         => $this->assignee_id,

            'is_coordinator'      => $role === 'coordinator',

            'can_view' => (
                $role === 'coordinator' ||
                $this->task_responsible_id == $user->user_id ||
                $this->assignee_id == $user->user_id
            ),
            'can_edit' => (
                $role === 'coordinator' ||
                $this->task_responsible_id == $user->user_id
            ),
        ];
    }
}
