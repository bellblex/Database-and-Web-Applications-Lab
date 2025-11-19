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

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }
}
