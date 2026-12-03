<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class StudentProfile extends Model
{
    protected $fillable = [
          'user_id',
    'student_number',
    'education_status',
    'phone',
    'gender',
    'faculty',
    'programme',
    'year_of_study',
    'graduation_year',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
{
    return $this->hasMany(Appointment::class);
}

public function cvDocuments(): HasMany
{
    return $this->hasMany(CvDocument::class);
}

public function currentCv()
{
    return $this->hasOne(CvDocument::class)
        ->where('is_current', true);
}

public function placementApplications(): HasMany
{
    return $this->hasMany(PlacementApplication::class);
}
}
