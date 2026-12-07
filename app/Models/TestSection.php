<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestSection extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'test_version_id',
        'skill',
        'order_no',
        'duration_min',
    ];

    public function testVersion(): BelongsTo
    {
        return $this->belongsTo(TestVersion::class);
    }

    public function questionGroups(): HasMany
    {
        return $this->hasMany(QuestionGroup::class)->orderBy('order_no');
    }
}