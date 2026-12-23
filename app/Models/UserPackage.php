<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserPackage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['user_id', 'package_id', 'voucher_id', 'order_item_id', 'attempts_left', 'expires_at'];

    #[Scope]
    protected function notExpired(Builder $query): void
    {
        $query->where('expires_at', '>', now());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function daysLeft(): int
    {
        return max(0, (int) ceil(now()->diffInDays($this->expires_at)));
    }

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'attempts_left' => 'integer',
        ];
    }
}
