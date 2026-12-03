<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlacementApplication extends Model
{
    protected $fillable = [
        'placement_opportunity_id',
        'student_profile_id',
        'cv_document_id',
        'cover_letter',
        'status',
        'company_feedback',
        'reviewed_at',
        'reviewed_by',
'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

   public function opportunity(): BelongsTo
{
    return $this->belongsTo(PlacementOpportunity::class, 'placement_opportunity_id');
}

    public function student(): BelongsTo
{
    return $this->belongsTo(StudentProfile::class, 'student_profile_id');
}

    public function cvDocument(): BelongsTo
{
    return $this->belongsTo(CvDocument::class, 'cv_document_id');
}

    public function reviewer(): BelongsTo
{
    return $this->belongsTo(User::class, 'reviewed_by');
}
}