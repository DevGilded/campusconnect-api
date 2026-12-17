<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
 * @method static \Illuminate\Database\Eloquent\Builder|Announcement active()
 * @method static \Illuminate\Database\Eloquent\Builder|Announcement pinned()
 */
class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'body', 'category',
        'priority', 'is_pinned', 'image_url', 'expires_at',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /*
    * @return BelongsTo<User, $this>
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    * @param Builder $query
    */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }

    /*
    * @param Builder $query
    */
    public function scopePinned(Builder $query): Builder
    {
        return $query->where('is_pinned', true);
    }

    /*
    * @param Builder $query
    * @param string $cat
    */
    public function scopeByCategory($query, string $cat): Builder
    {
        return $query->where('category', $cat);
    }
}
