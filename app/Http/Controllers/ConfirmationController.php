<?php

namespace App\Http\Controllers;

use App\Models\Confirmation;
use App\Models\Report;
use Illuminate\Http\Request;

class ConfirmationController extends Controller
{
    // Menampilkan formulir konfirmasi penemuan barang
    public function create($report_id)
    {
        $report = Report::where('type', 'lost')
            ->where('status', 'dipublikasikan')
            ->findOrFail($report_id);

        if ($report->user_id === auth()->id()) {
            abort(403, 'Kamu tidak dapat mengonfirmasi penemuan barang milik sendiri.');
        }

        return view('confirmations.create', compact('report'));
    }

    // Menyimpan konfirmasi penemuan barang
    public function store(Request $request, $report_id)
    {
        $report = Report::where('type', 'lost')
            ->where('status', 'dipublikasikan')
            ->findOrFail($report_id);

        if ($report->user_id === auth()->id()) {
            abort(403, 'Kamu tidak dapat mengonfirmasi penemuan barang milik sendiri.');
        }

        $validated = $request->validate([
            'proof_description' => 'required|string',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $proofImage = null;

        if ($request->hasFile('proof_image')) {
            $proofImage = $request->file('proof_image')
                ->store('confirmations', 'public');
        }

        Confirmation::create([
            'report_id' => $report->id,
            'user_id' => auth()->id(),
            'proof_description' => $validated['proof_description'],
            'proof_image' => $proofImage,
            'status' => 'menunggu',
        ]);

        return redirect()->route('reports.show', $report->id)
            ->with('success', 'Konfirmasi penemuan berhasil dikirim. Menunggu verifikasi admin.');
    }
}
