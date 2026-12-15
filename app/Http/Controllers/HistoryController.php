<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Claim;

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

        // Menggabungkan dan mengurutkan aktivitas terbaru
        $activities = $reports
            ->merge($claims)
            ->sortByDesc('created_at')
            ->values();

        return view('history.index', compact('activities'));
    }
}