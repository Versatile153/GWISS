<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'user_id', 'staff_number', 'first_name', 'last_name', 'other_name',
        'date_of_birth', 'gender', 'position', 'department', 'qualification',
        'hired_at', 'photo', 'address', 'emergency_contact_name',
        'emergency_contact_phone', 'bio','profile_photo', 'image_1', 'image_2', 'image_3',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hired_at'      => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->other_name} {$this->last_name}");
    }
    
    public function getProfilePhotoUrlAttribute()
{
    return $this->profile_photo 
        ? asset('storage/' . $this->profile_photo) 
        : null;
}

public function getImageUrlsAttribute()
{
    return array_values(array_filter([
        $this->image_1 ? asset('storage/' . $this->image_1) : null,
        $this->image_2 ? asset('storage/' . $this->image_2) : null,
        $this->image_3 ? asset('storage/' . $this->image_3) : null,
    ]));
}
}