<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    // BUAT LAPORAN

    // Menampilkan formulir laporan
    public function create()
    {
        $categories = Category::where('name', '!=', 'Lainnya')
            ->orderBy('name')
            ->get();

        $categories->push(Category::where('name', 'Lainnya')->first());

        return view('user.reports.create', compact('categories'));
    }

    // Menyimpan laporan baru dari user 
    public function store(Request $request)
    {
        // validasi dijalankan server (gagal= kembali ke form)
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
            'status' => 'menunggu',
        ]);

        return redirect()->route('user.reports.create')
            ->with('success', 'Laporan berhasil dikirim!');
    }

    // KATALOG & RIWAYAT LAPORAN

    // Menampilkan katalog laporan yang sudah dipublikasikan, bisa dicari
    public function index(Request $request)
    {
        $search = $request->input('search');

        $reports = Report::with(['user', 'category'])
            ->where('status', 'dipublikasikan')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->get();

        return view('user.catalog', compact('reports', 'search'));
    }

    // Menampilkan semua laporan milik user yang sedang login (terbaru di atas)
    public function myReports()
    {
        $reports = Report::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.reports.my-reports', compact('reports'));
    }

    // Menampilkan detail laporan (hanya yang sudah dipublikasikan)
    public function show($id)
    {
        $report = Report::with(['user', 'category'])
            ->where('status', 'dipublikasikan')
            ->findOrFail($id);

        return view('user.reports.show', compact('report'));
    }



}
