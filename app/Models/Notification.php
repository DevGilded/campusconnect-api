<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications'; // explicit — avoids Laravel conflicts

    protected $fillable = [
        'user_id', 'title', 'message', 'type', 'icon',
        'is_read', 'action_url', 'read_at',
    ];

    protected $casts = ['is_read' => 'boolean', 'read_at' => 'datetime'];

    /*
    * @return BelongsTo<User, $this>
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    * @param Builder $q
    */
    public function scopeUnread(Builder $q): Builder
    {
        return $q->where('is_read', false);
    }

    /*
    * @param Builder $q
    * @param string $t
    */
    public function scopeByType(Builder $q, string $t): Builder
    {
        return $q->where('type', $t);
    }

    public function markAsRead(): void
    {
        $this->update(['is_read' => true, 'read_at' => now()]);
    }
}
