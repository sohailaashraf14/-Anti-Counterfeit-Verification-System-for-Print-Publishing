<?php

namespace App\Services;

use App\Models\Document;
use App\Models\VerificationLog;
use Illuminate\Http\Request;

class VerificationService
{
    public function __construct(
        private GeoLocationService      $geoService,
        private AnomalyDetectionService $anomalyService
    ) {}

    /**
     * Main verification method.
     * Called every time someone scans a QR code.
     * Returns a result array with status and message.
     */
    public function verify(string $token, Request $request): array
    {
        // Step 1: Find the document by token
        $document = Document::where('verification_token', $token)->first();

        if (! $document) {
            return $this->result('invalid', 'This document does not exist in our system.', null);
        }

        // Step 2: Check document status
        if ($document->isRevoked()) {
            $this->logScan($document, $request, 'revoked');
            return $this->result('revoked', 'This document has been officially revoked.', $document);
        }

        if ($document->isExpired()) {
            $this->logScan($document, $request, 'expired');
            return $this->result('expired', 'This document has expired.', $document);
        }

        // Step 3: Log the scan with geolocation
        $log = $this->logScan($document, $request, 'authentic');

        // Step 4: Run anomaly detection
        $anomaly = $this->anomalyService->check($document, $log);

        if ($anomaly) {
            // Flag the scan and create an alert
            $log->update(['flagged' => true]);
            $this->anomalyService->createAlert($document, $anomaly);

            // Still show authentic (don't tip off counterfeiter)
            // but internally it's flagged for publisher review
        }

        return $this->result('authentic', 'This document is genuine and verified.', $document, $log);
    }

    /**
     * Log every scan to the database.
     */
    private function logScan(Document $document, Request $request, string $result): VerificationLog
    {
        $geo = $this->geoService->locate($request->ip());

        return VerificationLog::create([
            'document_id'  => $document->id,
            'ip_address'   => $request->ip(),
            'country'      => $geo['country'] ?? null,
            'city'         => $geo['city'] ?? null,
            'latitude'     => $geo['latitude'] ?? null,
            'longitude'    => $geo['longitude'] ?? null,
            'user_agent'   => $request->userAgent(),
            'device_type'  => $this->detectDevice($request->userAgent()),
            'result'       => $result,
            'scan_number'  => $document->verificationLogs()->count() + 1,
            'scanned_at'   => now(),
        ]);
    }

    private function detectDevice(string $userAgent): string
    {
        if (preg_match('/Mobile|Android|iPhone|iPad/', $userAgent)) {
            return 'mobile';
        }
        return 'desktop';
    }

    private function result(string $status, string $message, ?Document $document, ?VerificationLog $log = null): array
    {
        return compact('status', 'message', 'document', 'log');
    }
}
