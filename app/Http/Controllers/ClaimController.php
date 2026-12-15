<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Report;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    /// PENGAJUAN KLAIM

    // Menampilkan form pengajuan klaim untuk satu barang temuan
    public function create($report_id)
    {
        $report = Report::where('type', 'found')
            ->where('status', 'dipublikasikan')
            ->findOrFail($report_id);

        // Pengaman: pelapor tidak boleh mengklaim barang yang ia laporkan sendiri
        if ($report->user_id === auth()->id()) {
            abort(403, 'Kamu tidak dapat mengklaim barang milik sendiri.');
        }

        return view('user.claims-create', compact('report'));
    }

    // Menyimpan pengajuan klaim
    public function store(Request $request, $report_id)
    {
        $report = Report::where('type', 'found')
            ->where('status', 'dipublikasikan')
            ->findOrFail($report_id);

        if ($report->user_id === auth()->id()) {
            abort(403, 'Kamu tidak dapat mengklaim barang milik sendiri.');
        }

        $validated = $request->validate([
            'proof_description' => 'required|string',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // File bukti disimpan ke storage/app/public/claims.
        $proofImage = $request->file('proof_image')->store('claims', 'public');

        // Satu barang boleh diklaim beberapa orang; admin yang memutuskan
        Claim::create([
            'report_id' => $report->id,
            'user_id' => auth()->id(),
            'proof_description' => $validated['proof_description'],
            'proof_image' => $proofImage,
            'status' => 'menunggu',
        ]);

        return redirect()->route('reports.show', $report->id)
            ->with('success', 'Pengajuan klaim berhasil dikirim. Menunggu verifikasi admin.');
    }
}
