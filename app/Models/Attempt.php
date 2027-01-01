<?php

namespace App\Models;

use App\Notifications\StudentDashboardNotification;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
class Attempt extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::updated(function (Attempt $attempt): void {
            if (! $attempt->wasChanged('status') || $attempt->status !== 'graded' || $attempt->user === null) {
                return;
            }

            $attempt->user->notify(new StudentDashboardNotification(
                'Hasil ujian sudah dinilai',
                "Hasil {$attempt->testVersion->title} sudah tersedia untuk dilihat.",
                route('student.attempts.show', $attempt, false),
            ));
        });
    }

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_package_id',
        'test_version_id',
        'access_type',
        'guest_token',
        'status',
        'started_at',
        'finished_at',
        'violation_count',
        'overall_band',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'overall_band' => 'decimal:1',
        ];
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'preparing' => 'Menyiapkan tes',
            'ongoing' => 'Sedang dikerjakan',
            'submitted' => 'Menunggu penilaian',
            'graded' => 'Selesai dinilai',
            default => ucfirst((string) $this->status),
        });
    }

    protected function statusTone(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'graded' => 'green',
            'submitted' => 'amber',
            'ongoing', 'preparing' => 'blue',
            default => 'slate',
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function testVersion(): BelongsTo
    {
        return $this->belongsTo(TestVersion::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(AttemptSection::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function isOngoing(): bool
    {
        return $this->status === 'ongoing';
    }

    public function isSubmitted(): bool
    {
        return in_array($this->status, ['submitted', 'graded']);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function userPackage(): BelongsTo
    {
        return $this->belongsTo(UserPackage::class);
    }
}
