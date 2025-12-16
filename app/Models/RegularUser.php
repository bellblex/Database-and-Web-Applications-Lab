<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegularUser extends Model
{
    protected $table = 'regular_user';
    public $timestamps = false;
    protected $primaryKey = 'user_id';
    protected $fillable = ['user_id', 'profile_pic'];
    
    public function setProfilePicture(?string $path)
    {
        $this->profile_pic = $path;
        $this->save();
    }
}
