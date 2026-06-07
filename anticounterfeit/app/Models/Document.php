<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Services\TokenGeneratorService;
class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'publisher_id', 'document_type_id', 'title',
        'serial_number', 'verification_token', 'token_hash',
        'metadata', 'status', 'print_count',
        'valid_from', 'valid_until',
    ];

    protected $casts = [
        'metadata'    => 'array',
        'valid_from'  => 'datetime',
        'valid_until' => 'datetime',
    ];

    // ── Relationships ─────────────────────────────────────────────────────
    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function qrCode()
    {
        return $this->hasOne(QrCode::class);
    }

    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class);
    }

    public function counterfeitAlerts()
    {
        return $this->hasMany(CounterfeitAlert::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFlagged($query)
    {
        return $query->whereHas('verificationLogs', function ($q) {
            $q->where('flagged', true);
        });
    }

    // ── Business Logic ────────────────────────────────────────────────────
    public function isExpired(): bool
    {
        return $this->valid_until && now()->isAfter($this->valid_until);
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    public function scanCount(): int
    {
        return $this->verificationLogs()->count();
    }

    public function uniqueCountries(): int
    {
        return $this->verificationLogs()
            ->distinct('country')
            ->count('country');
    }
}
