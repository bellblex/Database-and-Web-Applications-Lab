<?php

namespace App\Models;

class Task extends BaseModel
{
    protected $table = 'task';
    protected $primaryKey = 'task_id';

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

    // -------------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------------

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

    // -------------------------------------------------------------
    // AUTHORIZATION HELPERS
    // -------------------------------------------------------------

    public function roleOf($userId)
    {
        return $this->project->roleOf($userId);
    }

    public function canBeEditedBy($user): bool
    {
        $role = $this->roleOf($user->user_id);

        return $role === 'coordinator'
            || $this->task_responsible_id == $user->user_id;
    }

    // -------------------------------------------------------------
    // QUERY HELPERS
    // -------------------------------------------------------------

    public static function visibleTo($userId, $projectId)
    {
        return static::with(['responsible', 'assignee', 'project'])
            ->join('related_to', 'related_to.project_id', '=', 'task.project_id')
            ->where('related_to.user_id', $userId)
            ->where('task.project_id', $projectId)
            ->select('task.*');
    }

    public function scopeSearch($query, $needle)
    {
        if (!$needle) return $query;

        $needle = strtolower($needle);

        return $query->where(function ($q) use ($needle) {
            $q->whereRaw('LOWER(task.name) LIKE ?', ["%$needle%"])
              ->orWhereRaw('LOWER(task.description) LIKE ?', ["%$needle%"]);
        });
    }

    // -------------------------------------------------------------
    // DATA FORMATTING FOR UI
    // -------------------------------------------------------------

    public function toArrayForProject($user): array
    {
        $role = $this->roleOf($user->user_id);

        return [
            'id'          => $this->task_id,
            'name'        => $this->name,
            'description' => $this->description,

            'status'      => $this->status,
            'priority'    => $this->priority,

            'created_at'  => $this->prettyDate($this->created_at),
            'due_at'      => $this->prettyDate($this->due_at),

            // DATE FIX HERE
            'raw_due_at'  => $this->htmlDate($this->due_at),

            'completed_at'=> $this->prettyDate($this->completed_at),

            'project' => $this->project,

            'responsible_name' => $this->responsible?->username,
            'assignee_name'    => $this->assignee?->username,

            'task_responsible_id' => $this->task_responsible_id,
            'assignee_id'         => $this->assignee_id,

            'is_coordinator' => $role === 'coordinator',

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
