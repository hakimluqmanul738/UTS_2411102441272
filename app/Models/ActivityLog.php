<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'application_id',
        'activity_date',
        'title',
        'description',
        'verification_status',
        'supervisor_note',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
