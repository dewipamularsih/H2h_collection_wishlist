<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = ['name', 'color'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
}
