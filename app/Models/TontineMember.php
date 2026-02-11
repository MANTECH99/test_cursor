<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TontineMember extends Model
{
    use HasFactory;

    protected $table = 'tontine_members';

    protected $fillable = [
        'tontine_id',
        'user_id',
        'position_order',
        'has_received',
    ];

    protected function casts(): array
    {
        return [
            'has_received' => 'bool',
        ];
    }

    public function tontine(): BelongsTo
    {
        return $this->belongsTo(Tontine::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

