<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Subreddit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'icon',
        'user_id',
        'is_private',
        'subscribers_count',
    ];

    protected $casts = [
        'is_private' => 'boolean',
    ];
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($subreddit) {
            if (empty($subreddit->slug)) {
                $subreddit->slug = Str::slug($subreddit->name);
            }
            if (!isset($subreddit->subscribers_count)) {
                $subreddit->subscribers_count = 0;
            }
        });
        
        static::updating(function ($subreddit) {
            if ($subreddit->isDirty('name')) {
                $subreddit->slug = Str::slug($subreddit->name);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function canEdit(User $user): bool
    {
        return $this->user_id === $user->id || $user->isAdmin();
    }
}
