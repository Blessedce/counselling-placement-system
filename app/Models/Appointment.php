<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'student_profile_id',
        'counsellor_profile_id',
        'scheduled_at',
        'duration_minutes',
        'meeting_type',
        'meeting_platform',
        'meeting_link',
        'location',
        'student_message',
        'counsellor_notes',
        'status',
        'response_message',
        'responded_at',
        'cancelled_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'responded_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

   public function student(): BelongsTo
{
    return $this->belongsTo(StudentProfile::class, 'student_profile_id');
}

public function counsellor(): BelongsTo
{
    return $this->belongsTo(CounsellorProfile::class, 'counsellor_profile_id');
}
}
