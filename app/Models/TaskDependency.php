<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskDependency extends BaseModel
{
    protected $table = 'task_dependency';
    protected $primaryKey = 'task_dependency_id';

    protected $fillable = [
        'predecessor_task_id',
        'successor_task_id',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static bool $storageEnsured = false;

    public static function ensureStorage(): void
    {
        if (self::$storageEnsured) {
            return;
        }

        try {
            if (!Schema::hasTable('task_dependency')) {
                DB::statement("
                    CREATE TABLE IF NOT EXISTS task_dependency (
                        task_dependency_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
                        predecessor_task_id INT NOT NULL REFERENCES task(task_id) ON DELETE CASCADE,
                        successor_task_id INT NOT NULL REFERENCES task(task_id) ON DELETE CASCADE,
                        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
                    )
                ");

                DB::statement("
                    CREATE UNIQUE INDEX IF NOT EXISTS task_dependency_unique
                    ON task_dependency (predecessor_task_id, successor_task_id)
                ");

                DB::statement("
                    CREATE INDEX IF NOT EXISTS task_dependency_successor_idx
                    ON task_dependency (successor_task_id)
                ");
            }

            self::$storageEnsured = true;
        } catch (\Throwable $e) {
            Log::warning('Failed to ensure task_dependency table', [
                'message' => $e->getMessage(),
            ]);
        }
    }

    public static function storageExists(): bool
    {
        try {
            return Schema::hasTable('task_dependency');
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function predecessor(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'predecessor_task_id', 'task_id');
    }

    public function successor(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'successor_task_id', 'task_id');
    }
}
