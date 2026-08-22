<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // টেবিলের নাম নির্দিষ্ট করে দেওয়া হলো
    protected $table = 'admins';

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'profile_image',
        'full_name',
        'username',
        'email',
        'phone',
        'password',
        'gender',
        'date_of_birth',
        'employee_id',
        'role',
        'status',
        'joining_date',
        'address',
    ];

    /**
     * Hidden attributes for arrays.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts for dates and types.
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date'  => 'date',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }
}
