<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Claim;
use App\Models\Confirmation;

class HistoryController extends Controller
{
    /// RIWAYAT AKTIVITAS
    // Menampilkan seluruh aktivitas pengguna (laporan, klaim, konfirmasi) terbaru di atas
    public function index()
    {
        $userId = auth()->id();

        // Mengambil seluruh laporan milik pengguna
        $reports = Report::with('category')
            ->where('user_id', $userId)
            ->get()
            ->map(function ($report) {
                $report->activity_type = 'laporan';
                return $report;
            });

        // Mengambil seluruh klaim milik pengguna
        $claims = Claim::with('report.category')
            ->where('user_id', $userId)
            ->get()
            ->map(function ($claim) {
                $claim->activity_type = 'klaim';
                return $claim;
            });

        // konfirmasi penemuan milik pengguna
        $confirmations = Confirmation::with('report.category')
            ->where('user_id', $userId)
            ->get()
            ->map(function ($confirmation) {
                $confirmation->activity_type = 'konfirmasi';
                return $confirmation;
            });

        // Menggabungkan dan mengurutkan aktivitas terbaru
        $activities = $reports
            ->merge($claims)
            ->merge($confirmations)
            ->sortByDesc('created_at')
            ->values();

        return view('user.history', compact('activities'));
    }
}
