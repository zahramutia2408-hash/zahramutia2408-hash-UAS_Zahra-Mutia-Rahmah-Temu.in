<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Report;
use App\Models\Claim;
use App\Models\Confirmation;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /// DASHBOARD
    public function index()
    {
        // hanya akun role 'user' yg terhitung
        $totalUsers = User::where('role', 'user')->count();

        $totalReports = Report::count();

        // Laporan yg masih menunggu kepastian admin
        $pendingReports = Report::where('status', 'menunggu')->count();

        $totalClaims = Claim::count();

        $totalConfirmations = Confirmation::count();

        // Data jumlah laporan per bulan
        $monthlyReports = Report::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('total', 'month');

        // Menyiapkan data untuk 12 bulan
        $reportChart = [];

        for ($month = 1; $month <= 12; $month++) {
            $reportChart[] = $monthlyReports[$month] ?? 0;
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalReports',
            'pendingReports',
            'totalClaims',
            'totalConfirmations',
            'reportChart'
        ));
    }

    /// KELOLA LAPORAN

    // Menampilkan semua laporan (terbaru diatas)
    public function reports()
    {
        $reports = Report::with(['user', 'category'])
            ->latest()
            ->get();

        return view('admin.reports', compact('reports'));
    }

    // Menampilkan form tambah lamporan oleh admin
    public function createReport()
    {
        $categories = Category::where('name', '!=', 'Lainnya')
            ->orderBy('name')
            ->get();

        $categories->push(Category::where('name', 'Lainnya')->first());

        return view('admin.reports-create', compact('categories'));
    }

    // Menyimpan laporan baru dari admin
    public function storeReport(Request $request)
    {
        // validasi dijalankan server (gagal = kembali ke form)
        $validated = $request->validate([
            'type' => 'required|in:lost,found',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'incident_date' => 'required|date',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan file ke storage/app/public/reports, lalu ambil path-nya
        $imagePath = $request->file('image')->store('reports', 'public');

        // status ditentukan di server bukan dari form
        Report::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'incident_date' => $validated['incident_date'],
            'image_path' => $imagePath,
            'status' => 'dipublikasikan',
        ]);

        return redirect()->route('admin.reports')
            ->with('success', 'Laporan berhasil ditambahkan dan langsung dipublikasikan.');
    }

    // Menyetujui laporan dari user, sehingga tampil di katalog
    public function approveReport($id)
    {
        $report = Report::findOrFail($id);

        // Hanya laporan yang masih 'menunggu' yang boleh diproses
        if ($report->status !== 'menunggu') {
            return back()->with('error', 'Laporan ini sudah diproses.');
        }

        $report->update([
            'status' => 'dipublikasikan',
        ]);

        return back()->with('success', 'Laporan berhasil disetujui dan dipublikasikan.');
    }

    // menolak laoran dari user
    public function rejectReport($id)
    {
        $report = Report::findOrFail($id);

        if ($report->status !== 'menunggu') {
            return back()->with('error', 'Laporan ini sudah diproses.');
        }

        $report->update([
            'status' => 'ditolak',
        ]);

        return back()->with('success', 'Laporan berhasil ditolak.');
    }

    /// KELOLA KONFIRMASI

    // Menampilkan seluruh konfirmasi penemuan barang
    public function confirmations()
    {
        $confirmations = Confirmation::with(['user', 'report'])
            ->latest()
            ->get();

        return view('admin.confirmations', compact('confirmations'));
    }

    // Menyetujui konfirmasi penemuan
    public function approveConfirmation($id)
    {
        $confirmation = Confirmation::with('report')->findOrFail($id);

        if ($confirmation->status !== 'menunggu') {
            return back()->with('error', 'Konfirmasi ini sudah diproses.');
        }

        $confirmation->update([
            'status' => 'disetujui',
        ]);

        // Barang hilang dianggap sudah ditemukan, jadi laporannya 'selesai'
        $confirmation->report->update([
            'status' => 'selesai',
        ]);

        return back()->with(
            'success',
            'Konfirmasi berhasil disetujui dan laporan telah diselesaikan.'
        );
    }

    // Menolak konfirmasi penemuan
    public function rejectConfirmation($id)
    {
        $confirmation = Confirmation::findOrFail($id);

        if ($confirmation->status !== 'menunggu') {
            return back()->with('error', 'Konfirmasi ini sudah diproses.');
        }

        $confirmation->update([
            'status' => 'ditolak',
        ]);

        return back()->with('success', 'Konfirmasi berhasil ditolak.');
    }

    /// KELOLA KLAIM

    // Menampilkan semua pengajuan klaim (padanan "daftar transaksi")
    public function claims()
    {
        $claims = Claim::with(['user', 'report'])
            ->latest()
            ->get();

        return view('admin.claims', compact('claims'));
    }

    // menyetujui klaim
    public function approveClaim($id)
    {
        $claim = Claim::findOrFail($id);

        if ($claim->status !== 'menunggu') {
            return back()->with('error', 'Klaim ini sudah diproses.');
        }

        $claim->update([
            'status' => 'disetujui',
        ]);

        // Barang dianggap sudah berhasil diklaim = status selesai
        $claim->report->update([
            'status' => 'selesai',
        ]);

        return back()->with('success', 'Klaim berhasil disetujui.');
    }

    // menolak klaim
    public function rejectClaim($id)
    {
        $claim = Claim::findOrFail($id);

        if ($claim->status !== 'menunggu') {
            return back()->with('error', 'Klaim ini sudah diproses.');
        }

        $claim->update([
            'status' => 'ditolak',
        ]);

        return back()->with('success', 'Klaim berhasil ditolak.');
    }

    // PENCARIAN (SEARCH)

    // Mencari di laporan, klaim dan pengguna
    public function search(Request $request)
    {
        $search = trim($request->input('search', ''));

        $reports = collect();
        $claims = collect();
        $users = collect();

        if ($search !== '') {

            // Pencarian laporan
            $reports = Report::with(['user', 'category'])
                ->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                })
                ->latest()
                ->get();

            // Pencarian klaim
            $claims = Claim::with(['user', 'report'])
                ->where(function ($query) use ($search) {
                    $query->where('status', 'like', "%{$search}%")
                        ->orWhere('proof_description', 'like', "%{$search}%")
                        ->orWhereHas('report', function ($q) use ($search) {
                            $q->where('title', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                })
                ->latest()
                ->get();

            // Pencarian pengguna
            $users = User::where('role', 'user')
                ->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                ->latest()
                ->get();
        }

        return view('admin.search', compact(
            'search',
            'reports',
            'claims',
            'users'
        ));
    }

    // KELOLA PENGGUNA
    // menampilkan semua akun (user dan admin)
    public function users()
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    // menampilkan form edit pengguna
    public function editUser($id)
    {
        // Admin tidak boleh mengedit akun sendiri
        if ((int) $id === auth()->id()) {
            abort(403, 'Anda tidak dapat mengedit akun sendiri melalui Kelola Pengguna.');
        }

        $user = User::findOrFail($id);

        return view('admin.users-edit', compact('user'));
    }

    // menyimpan perubahan data (termasuk role)
    public function updateUser(Request $request, $id)
    {
        // Admin tidak boleh mengubah data atau role akun sendiri
        if ((int) $id === auth()->id()) {
            abort(403, 'Anda tidak dapat mengubah akun sendiri melalui Kelola Pengguna.');
        }

        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'nullable|string|max:30',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:user,admin',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // menghapus pengguna
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // Admin tidak boleh menghapus akunnya sendiri
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menghapus akun sendiri.');
        }

        // Akun admin tidak boleh dihapus melalui fitur ini
        if ($user->role === 'admin') {
            return back()->with('error', 'Akun admin tidak dapat dihapus.');
        }

        // Laporan, klaim, dan konfirmasi milik pengguna ikut terhapus
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'Pengguna berhasil dihapus.');
    }



}
