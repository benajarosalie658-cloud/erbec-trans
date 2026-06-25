<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    protected $table = 'job_offers';
    
    protected $fillable = [
        'recruiter_id',
        'title',
        'description',
        'location',
        'contract_type',
        'salary_min',
        'salary_max',
        'expiry_date',
        'is_active',
        'views_count',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'is_active' => 'boolean',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
    ];

    public function recruiter()
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_offer_id');
    }

    public function isExpired()
    {
        return $this->expiry_date->isPast();
    }

    public function getSalaryRangeAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return number_format($this->salary_min, 0, ',', ' ') . ' - ' . number_format($this->salary_max, 0, ',', ' ') . ' FCFA';
        } elseif ($this->salary_min) {
            return 'À partir de ' . number_format($this->salary_min, 0, ',', ' ') . ' FCFA';
        } elseif ($this->salary_max) {
            return 'Jusqu\'à ' . number_format($this->salary_max, 0, ',', ' ') . ' FCFA';
        }
        return 'À négocier';
    }
}