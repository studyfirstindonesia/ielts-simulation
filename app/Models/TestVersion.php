<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestVersion extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'title',
        'kind',
        'access',
        'status',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(TestSection::class)->orderBy('order_no');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFree($query)
    {
        return $query->where('access', 'free');
    }
}