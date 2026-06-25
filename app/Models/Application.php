<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $table = 'applications';

    protected $fillable = [
        'candidate_id',
        'job_offer_id',
        'status',
        'cover_letter',
        'resume_path',
        'interview_date',
        'interview_notes',
        'recruiter_comments',
    ];

    protected $casts = [
        'interview_date' => 'datetime',
    ];

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function jobOffer()
    {
        return $this->belongsTo(JobOffer::class, 'job_offer_id');
    }

    public function offre()
    {
        return $this->belongsTo(JobOffer::class, 'job_offer_id');
    }
}