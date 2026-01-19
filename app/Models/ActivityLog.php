<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    /**
     * Get the user that caused this activity.
     */
    public function causer(): MorphTo
    {
        return $this->morphTo('causer');
    }

    /**
     * Get the subject that this activity is about.
     */
    public function subject(): MorphTo
    {
        return $this->morphTo('subject');
    }
}
