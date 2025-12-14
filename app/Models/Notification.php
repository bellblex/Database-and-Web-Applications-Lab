<?php
namespace App\Models;

use App\Models\Project;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notification';
    protected $primaryKey = 'notification_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'message_',
        'created_at',
        'receiver_id',
    ];
    protected $casts = [
            'created_at' => 'date',
        ];
    /**
     * Create a coordination change notification
     */
    public static function createCoordinationChange(Project $project, int $receiverId): void
    {
        $notification = self::create([
            'title'       => 'New Coordinator',
            'message_'    => 'The project "' . $project->name . '" has a new coordinator!',
            'created_at'  => now(),
            'receiver_id' => $receiverId,
        ]);

        $notification->getConnection()
            ->table('coordinate_change_notification')
            ->insert([
                'notification_id' => $notification->notification_id,
                'project_id'      => $project->project_id,
            ]);
    }

}