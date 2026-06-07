<?php

namespace App\Services;

use App\Models\Document;
use App\Models\VerificationLog;
use App\Models\CounterfeitAlert;
use App\Notifications\CounterfeitAlertNotification;

class AnomalyDetectionService
{
    /**
     * Run all anomaly checks on a fresh scan.
     * Returns the anomaly type string, or null if everything is fine.
     */
    public function check(Document $document, VerificationLog $latestLog): ?string
    {
        // Rule 1: High scan velocity
        // More than 20 scans in the last 60 minutes = suspicious
        $recentScans = $document->verificationLogs()
            ->where('scanned_at', '>=', now()->subMinutes(60))
            ->count();

        if ($recentScans > 20) {
            return 'high_scan_velocity';
        }

        // Rule 2: Geographic impossibility
        // Same document scanned from 2 countries within 30 minutes
        $recentCountries = $document->verificationLogs()
            ->where('scanned_at', '>=', now()->subMinutes(30))
            ->whereNotNull('country')
            ->distinct('country')
            ->pluck('country');

        if ($recentCountries->count() > 2) {
            return 'geo_anomaly';
        }

        // Rule 3: Scan count far exceeds print count
        // If 10 copies were printed but 500 scans happened = counterfeit
        if ($document->print_count > 0) {
            $totalScans = $document->verificationLogs()->count();
            $ratio = $totalScans / $document->print_count;

            if ($ratio > 10) {
                return 'scan_print_ratio_exceeded';
            }
        }

        return null;
    }

    /**
     * Create a counterfeit alert and notify the publisher.
     */
    public function createAlert(Document $document, string $alertType): CounterfeitAlert
    {
        $descriptions = [
            'high_scan_velocity'         => 'More than 20 scans in 60 minutes detected.',
            'geo_anomaly'                => 'Document scanned from multiple countries within 30 minutes.',
            'scan_print_ratio_exceeded'  => 'Total scan count is 10x higher than declared print count.',
        ];

        $severities = [
            'high_scan_velocity'        => 'medium',
            'geo_anomaly'               => 'high',
            'scan_print_ratio_exceeded' => 'critical',
        ];

        $alert = CounterfeitAlert::create([
            'document_id' => $document->id,
            'alert_type'  => $alertType,
            'description' => $descriptions[$alertType] ?? 'Anomaly detected.',
            'severity'    => $severities[$alertType] ?? 'medium',
        ]);

        // Notify the publisher via email
        $document->publisher->notify(new CounterfeitAlertNotification($alert));

        return $alert;
    }
}
