<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'phone',
        'role_level',
        'assigned_stores',
        'can_delete',
        'can_view_report',
        'can_create_member',
        'can_create_promo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'assigned_stores' => 'array',
            'can_delete' => 'boolean',
            'can_view_report' => 'boolean',
            'can_create_member' => 'boolean',
            'can_create_promo' => 'boolean',
        ];
    }

    /**
     * Check if user is Company (Level 1)
     */
    public function isCompany(): bool
    {
        return $this->role_level === 1;
    }

    /**
     * Check if user is Manager (Level 2)
     */
    public function isManager(): bool
    {
        return $this->role_level === 2;
    }

    /**
     * Check if user is Vaporista (Level 3)
     */
    public function isVaporista(): bool
    {
        return $this->role_level === 3;
    }

    /**
     * Check if user is Member (Level 4)
     */
    public function isMember(): bool
    {
        return $this->role_level === 4;
    }
}
