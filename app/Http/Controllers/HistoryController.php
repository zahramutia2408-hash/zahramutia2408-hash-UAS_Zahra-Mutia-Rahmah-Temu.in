<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Claim;
use App\Models\Confirmation;

class HistoryController extends Controller
{
    public function index()
    {
        // Mengambil seluruh laporan milik pengguna
        $reports = Report::with('category')
            ->where('user_id', auth()->id())
            ->get()
            ->map(function ($report) {
                $report->activity_type = 'laporan';
                return $report;
            });

        // Mengambil seluruh klaim milik pengguna
        $claims = Claim::with('report.category')
            ->where('user_id', auth()->id())
            ->get()
            ->map(function ($claim) {
                $claim->activity_type = 'klaim';
                return $claim;
            });

        // Mengambil seluruh konfirmasi penemuan milik pengguna
        $confirmations = Confirmation::with('report.category')
            ->where('user_id', auth()->id())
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

        return view('history.index', compact('activities'));
    }
}
