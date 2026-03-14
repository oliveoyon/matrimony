<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Services\MembershipPolicyService;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Fillable Fields
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'looking_for',
        'feature_id',
        'membership_expired_at',
        'role',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden Fields
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'email_verified_at'     => 'datetime',
        'membership_expired_at' => 'datetime',
        'status'                => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // 🔹 Membership Plan (belongs to Feature)
    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }

    // 🔹 Profile (1-1)
    public function profile()
    {
        return $this->hasOne(MemberProfile::class);
    }

    // 🔹 Addresses
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function presentAddress()
    {
        return $this->hasOne(Address::class)->where('type', 'present');
    }

    public function permanentAddress()
    {
        return $this->hasOne(Address::class)->where('type', 'permanent');
    }

    // 🔹 Family Info
    public function family()
    {
        return $this->hasOne(FamilyInformation::class);
    }

    // 🔹 Education
    public function educations()
    {
        return $this->hasMany(EducationHistory::class);
    }

    // 🔹 Career
    public function careers()
    {
        return $this->hasMany(CareerHistory::class);
    }

    public function membershipPayments()
    {
        return $this->hasMany(MembershipPayment::class);
    }

    public function membershipActionLogs()
    {
        return $this->hasMany(MembershipActionLog::class);
    }

    public function shortlists()
    {
        return $this->hasMany(Shortlist::class);
    }

    public function shortlistedBy()
    {
        return $this->hasMany(Shortlist::class, 'target_user_id');
    }

    public function profileViewsGiven()
    {
        return $this->hasMany(ProfileView::class, 'viewer_user_id');
    }

    public function profileViewsReceived()
    {
        return $this->hasMany(ProfileView::class, 'viewed_user_id');
    }

    public function interestsSent()
    {
        return $this->hasMany(Interest::class, 'sender_id');
    }

    public function interestsReceived()
    {
        return $this->hasMany(Interest::class, 'receiver_id');
    }

    public function ignoredMembers()
    {
        return $this->hasMany(IgnoredMember::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function galleryImages()
    {
        return $this->hasMany(MemberGalleryImage::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class)
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // 🔹 Physical Attributes
    public function physical()
    {
        return $this->hasOne(PhysicalAttribute::class);
    }

    // 🔹 Partner Expectation
    public function partnerExpectation()
    {
        return $this->hasOne(PartnerExpectation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods (Very Useful)
    |--------------------------------------------------------------------------
    */

    // Check if membership is active
    public function hasActiveMembership()
    {
        return $this->membership_expired_at &&
               $this->membership_expired_at->isFuture();
    }

    // Check if admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isEffectiveFreePlan(): bool
    {
        return app(MembershipPolicyService::class)->isEffectiveFree($this);
    }

    public function getProfileImageAttribute(): string
    {
        $photo = $this->profile?->photo;
        if (! empty($photo)) {
            return asset($photo);
        }

        return $this->profile?->gender === 'female'
            ? asset('img/female.png')
            : asset('img/male.png');
    }
}
