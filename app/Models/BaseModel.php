<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BaseModel extends Model
{
    /** All your models disable timestamps */
    public $timestamps = false;

    /**
     * Format a Carbon date into YYYY-MM-DD for <input type="date">
     */
    protected function htmlDate(?Carbon $value): ?string
    {
        return $value?->format('Y-m-d');
    }

    /**
     * Format a date for UI display (example: "12 Mar 2025")
     */
    protected function prettyDate(?Carbon $value): ?string
    {
        return $value?->format('d M Y');
    }
}
