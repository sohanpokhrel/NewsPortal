<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * The posts that belong to the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    /**
     * Get all of the section_ads for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function section_ads(): HasMany
    {
        return $this->hasMany(SectionAd::class);
    }

    /**
     * Get all of the fixed_ads for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function fixed_ads(): HasMany
    {
        return $this->hasMany(FixedAd::class);
    }
}
