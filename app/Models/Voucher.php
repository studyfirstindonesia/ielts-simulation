<?php

namespace App\Models;

use App\Exceptions\VoucherRedemptionException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Voucher extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['code', 'order_id', 'assigned_email', 'redeemed_by', 'max_uses', 'used_count', 'redeemed_at'];

    public static function redeemFor(User $user, string $code): Collection
    {
        return DB::transaction(function () use ($user, $code): Collection {
            $voucher = self::query()
                ->where('code', Str::upper(trim($code)))
                ->lockForUpdate()
                ->first();

            if ($voucher === null || strcasecmp($voucher->assigned_email, $user->email) !== 0) {
                throw new VoucherRedemptionException('Kode voucher tidak valid atau bukan untuk akun ini.');
            }

            $order = Order::query()
                ->with('items.package')
                ->lockForUpdate()
                ->findOrFail($voucher->order_id);

            if ($order->user_id !== null && (int) $order->user_id !== $user->id) {
                throw new VoucherRedemptionException('Kode voucher tidak valid atau bukan untuk akun ini.');
            }

            if ($order->status === 'pending') {
                throw new VoucherRedemptionException('Voucher ini belum aktif karena pembayaran belum terkonfirmasi.');
            }

            if ($order->status !== 'paid') {
                throw new VoucherRedemptionException('Voucher ini sudah tidak berlaku.');
            }

            if ($order->items->isEmpty()) {
                throw new VoucherRedemptionException('Pesanan belum memiliki paket. Silakan hubungi admin.');
            }

            if ($voucher->redeemed_by !== null || $voucher->used_count >= $voucher->max_uses) {
                throw new VoucherRedemptionException('Voucher ini sudah pernah digunakan.');
            }

            $voucher->redeemed_by = $user->id;
            $voucher->redeemed_at = now();
            $voucher->used_count++;
            $voucher->save();

            if ($order->user_id === null) {
                $order->user_id = $user->id;
                $order->save();
            }

            foreach ($order->items as $orderItem) {
                UserPackage::create([
                    'user_id' => $user->id,
                    'package_id' => $orderItem->package_id,
                    'voucher_id' => $voucher->id,
                    'order_item_id' => $orderItem->id,
                    'attempts_left' => $orderItem->max_attempts,
                    'expires_at' => now()->addDays($orderItem->active_days),
                ]);
            }

            return $voucher->userPackages()->with('package')->get();
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function redeemer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'redeemed_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'redeemed_by');
    }

    public function userPackages(): HasMany
    {
        return $this->hasMany(UserPackage::class);
    }

    protected function casts(): array
    {
        return [
            'redeemed_at' => 'datetime',
        ];
    }
}
