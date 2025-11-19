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
        'notification_id'
    ];
}
