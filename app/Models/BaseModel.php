<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BaseModel extends Model
{
    /** All your models disable timestamps */
    public $timestamps = false;

    /**
     * Format a Carbon date into YYYY-MM-DD 
     */
    protected function htmlDate(?Carbon $value): ?string
    {
        return $value?->format('Y-m-d');
    }

    /**
     * Format a date for UI display 
     */
    protected function prettyDate(?Carbon $value): ?string
    {
        return $value?->format('d M Y');
    }
}
