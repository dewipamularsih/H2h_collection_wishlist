<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    public const CATEGORIES = [
        'photocard' => 'Photocard',
        'album' => 'Album',
        'merch' => 'Merch / Lightstick',
        'other' => 'Lainnya',
    ];

    public const CARD_TYPES = [
        'Album PC', 'POB', 'Lucky Draw', 'Fansign / Event',
        "Season's Greetings", 'Photocard Pack', 'Lainnya',
    ];

    protected $fillable = [
        'category', 'member_id', 'album_id', 'title', 'version', 'card_type',
        'status', 'for_trade', 'qty', 'price', 'target_price', 'purchased_at',
        'source', 'condition', 'notes', 'image_path',
    ];

    protected $casts = [
        'for_trade' => 'boolean',
        'qty' => 'integer',
        'price' => 'integer',
        'target_price' => 'integer',
        'purchased_at' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function scopeOwned(Builder $q): Builder
    {
        return $q->where('status', 'owned');
    }

    public function scopeWishlist(Builder $q): Builder
    {
        return $q->where('status', 'wishlist');
    }

    public function getDisplayTitleAttribute(): string
    {
        if ($this->title) {
            return $this->title;
        }

        $parts = array_filter([$this->member?->name, $this->album?->title, $this->version]);

        return $parts ? implode(' · ', $parts) : 'Tanpa judul';
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }

    public function getTotalAttribute(): int
    {
        return ($this->price ?? 0) * $this->qty;
    }
}
