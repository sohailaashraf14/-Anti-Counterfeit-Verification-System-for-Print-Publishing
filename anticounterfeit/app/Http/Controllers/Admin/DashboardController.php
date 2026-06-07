<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\VerificationLog;
use App\Models\CounterfeitAlert;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $publisher = Auth::user();

        $stats = [
            'total_documents'     => Document::where('publisher_id', $publisher->id)->count(),
            'active_documents'    => Document::where('publisher_id', $publisher->id)->where('status', 'active')->count(),
            'revoked_documents'   => Document::where('publisher_id', $publisher->id)->where('status', 'revoked')->count(),
            'total_scans'         => VerificationLog::whereHas('document', fn($q) =>
            $q->where('publisher_id', $publisher->id)
            )->count(),
            'scans_today'         => VerificationLog::whereHas('document', fn($q) =>
            $q->where('publisher_id', $publisher->id)
            )->whereDate('scanned_at', today())->count(),
            'open_alerts'         => CounterfeitAlert::whereHas('document', fn($q) =>
            $q->where('publisher_id', $publisher->id)
            )->whereNull('resolved_at')->count(),
            'critical_alerts'     => CounterfeitAlert::whereHas('document', fn($q) =>
            $q->where('publisher_id', $publisher->id)
            )->where('severity', 'critical')->whereNull('resolved_at')->count(),
        ];

        // Scan activity for chart — last 30 days
        $scanActivity = VerificationLog::whereHas('document', fn($q) =>
        $q->where('publisher_id', $publisher->id)
        )
            ->where('scanned_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(scanned_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Most scanned documents
        $topDocuments = Document::where('publisher_id', $publisher->id)
            ->withCount('verificationLogs')
            ->orderByDesc('verification_logs_count')
            ->limit(5)
            ->get();

        // Recent alerts
        $recentAlerts = CounterfeitAlert::whereHas('document', fn($q) =>
        $q->where('publisher_id', $publisher->id)
        )
            ->with('document')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'stats', 'scanActivity', 'topDocuments', 'recentAlerts'
        ));
    }
}
