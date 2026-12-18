<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    public const TYPES = ['Single', 'Mini Album', 'Full Album', 'Remix', 'Special / Event'];

    protected $fillable = ['title', 'type', 'release_date'];

    protected $casts = ['release_date' => 'date'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
}
