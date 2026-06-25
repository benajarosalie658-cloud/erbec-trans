<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasProfilePhoto;
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'company_name',
        'phone',
        'address',
        'cv_path',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // === RELATIONS ===

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function jobOffers()
    {
        return $this->hasMany(JobOffer::class, 'recruiter_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'candidate_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // === VÉRIFICATIONS DE RÔLE ===

    public function isAdmin()
    {
        return $this->role_id === 1;
    }

    public function isRecruiter()
    {
        return $this->role_id === 2;
    }

    public function isCandidate()
    {
        return $this->role_id === 3;
    }

    // === ACCESSORS ===

    public function getUnreadNotificationsCountAttribute()
    {
        return $this->notifications()->where('is_read', false)->count();
    }
}