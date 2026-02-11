<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tontine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'amount_per_cycle',
        'frequency',
        'total_members',
        'current_cycle',
        'status',
        'join_code',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function memberEntries(): HasMany
    {
        return $this->hasMany(TontineMember::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'tontine_members')
            ->withPivot(['position_order', 'has_received'])
            ->withTimestamps()
            ->orderBy('tontine_members.position_order');
    }

    public function cycles(): HasMany
    {
        return $this->hasMany(Cycle::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }
}

