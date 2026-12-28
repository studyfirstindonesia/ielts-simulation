<?php

namespace App\Models;

use App\Notifications\StudentDashboardNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::created(function (Certificate $certificate): void {
            $attempt = $certificate->attempt()->with(['testVersion', 'user'])->first();

            if ($attempt?->user === null) {
                return;
            }

            $attempt->user->notify(new StudentDashboardNotification(
                'Sertifikat sudah diterbitkan',
                "Sertifikat untuk {$attempt->testVersion->title} sudah tersedia.",
                route('student.certificates.index', [], false),
            ));
        });
    }

    public $timestamps = false;

    protected $fillable = ['attempt_id', 'serial_no', 'pdf_path', 'issued_at', 'revoked_at'];

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }
}
