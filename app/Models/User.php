<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        'name',
        'phone',
        'email',
        'password',
        'role',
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function createdTontines(): HasMany
    {
        return $this->hasMany(Tontine::class, 'created_by');
    }

    public function tontines(): BelongsToMany
    {
        return $this->belongsToMany(Tontine::class, 'tontine_members')
            ->withPivot(['position_order', 'has_received'])
            ->withTimestamps();
    }

    public function tontineMemberships(): HasMany
    {
        return $this->hasMany(TontineMember::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function beneficiaryCycles(): HasMany
    {
        return $this->hasMany(Cycle::class, 'beneficiary_user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
