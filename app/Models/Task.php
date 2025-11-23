<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'task_list_id',
        'task_responsible_id',
        'assignee_id',
        'notification_id',
    ];

    protected $casts = [
        'created_at' => 'date',
        'completed_at' => 'date',
        'due_at' => 'date',
        'nr_comment' => 'integer',
    ];

    /** RELATIONSHIPS **/

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'task_responsible_id', 'user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id', 'user_id');
    }

    /** BUSINESS LOGIC MOVED FROM CONTROLLER **/

    public function toArrayForList(): array
    {
        return [
            'id' => $this->task_id,
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'due_at' => $this->due_at?->format('d M Y'),
            'project_name' => $this->project->name ?? null,

            'responsible_name' => $this->responsible?->username,
            'assignee_name' => $this->assignee?->username,

            'is_mine' => auth()->id() === $this->task_responsible_id
                     || auth()->id() === $this->assignee_id,
        ];
    }

    public function canBeEditedBy($user): bool
    {
        $role = $this->project->users()
            ->where('users.user_id', $user->user_id)
            ->first()
            ->pivot
            ->user_role;

        return $role === 'coordinator' ||
            $this->task_responsible_id === $user->user_id;
    }


    public function toArrayForProject($user): array
    {
        $role = $this->project->users()
            ->where('users.user_id', $user->user_id)
            ->first()
            ->pivot
            ->user_role;

        return [
            'id' => $this->task_id,
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,

            'due_at' => $this->due_at?->format('d M Y'),
            'raw_due_at' => $this->due_at,
            'created_at' => $this->created_at,

            'responsible_name' => $this->responsible?->username,
            'assignee_name' => $this->assignee?->username,

            'task_responsible_id' => $this->task_responsible_id,
            'assignee_id' => $this->assignee_id,

            'is_coordinator' => $role === 'coordinator',

            'can_view' =>
                $role === 'coordinator' ||
                $this->task_responsible_id === $user->user_id ||
                $this->assignee_id === $user->user_id,

            'can_edit' =>
                $role === 'coordinator' ||
                $this->task_responsible_id === $user->user_id,
        ];
    }

}
