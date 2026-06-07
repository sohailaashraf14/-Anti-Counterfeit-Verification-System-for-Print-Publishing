<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Support\Str;

class TokenGeneratorService
{
    /**
     * Generate a cryptographically secure, unique verification token.
     * Uses HMAC-SHA256 — the same algorithm used in bank transactions.
     */
    public function generateToken(Document $document): string
    {
        // Step 1: Create a unique nonce (number used once)
        $nonce = Str::random(32);

        // Step 2: Build the payload — everything that makes this document unique
        $payload = implode('|', [
            $document->id,
            $document->publisher_id,
            $document->serial_number,
            $nonce,
            now()->timestamp,
        ]);

        // Step 3: Sign it with HMAC-SHA256 using your APP_KEY as the secret
        // This means ONLY your server can generate a valid token
        $signature = hash_hmac(
            'sha256',
            $payload,
            config('app.key')
        );

        // Step 4: Return a URL-safe token combining nonce + signature
        return base64_encode($nonce . ':' . $signature);
    }

    /**
     * Build the full signed verification URL that goes into the QR code.
     * This is what gets printed — a URL only YOUR server can verify.
     */
    public function buildVerificationUrl(Document $document): string
    {
        return route('verify.document', [
            'token' => $document->verification_token,
        ]);
    }

    /**
     * Generate a short unique serial number for human readability.
     * Format: PUB-2025-XXXX-XXXX (publisher prefix + year + random)
     */
    public function generateSerialNumber(int $publisherId): string
    {
        $prefix = strtoupper(substr(
            Document::find($publisherId)?->publisher->name ?? 'DOC',
            0, 3
        ));

        return sprintf(
            '%s-%s-%s-%s',
            $prefix,
            date('Y'),
            strtoupper(Str::random(4)),
            strtoupper(Str::random(4))
        );
    }
}
