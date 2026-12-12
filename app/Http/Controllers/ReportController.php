<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    // Menampilkan formulir laporan
    public function create()
    {
        $categories = Category::where('name', '!=', 'Lainnya')
            ->orderBy('name')
            ->get();

        $categories->push(Category::where('name', 'Lainnya')->first());

        return view('reports.create', compact('categories'));
    }


    // Menyimpan laporan ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:lost,found',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'private_details' => 'required|string',
            'location' => 'required|string|max:255',
            'incident_date' => 'required|date',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('reports', 'public');
        }

        Report::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'private_details' => $validated['private_details'] ?? null,
            'location' => $validated['location'],
            'incident_date' => $validated['incident_date'],
            'image_path' => $imagePath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('reports.create')
            ->with('success', 'Laporan berhasil dikirim!');
    }
    public function lost()
    {
        $reports = Report::with(['user', 'category'])
            ->where('type', 'lost')
            ->where('status', 'dipublikasikan')
            ->latest()
            ->get();

        return view('reports.index', compact('reports'));
    }

    public function found()
    {
        $reports = Report::with(['user', 'category'])
            ->where('type', 'found')
            ->where('status', 'dipublikasikan')
            ->latest()
            ->get();

        return view('reports.index', compact('reports'));
    }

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

        return view('catalog.index', compact('reports', 'search'));
    }

    public function myReports()
    {
        $reports = Report::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('reports.my-reports', compact('reports'));
    }


    public function show($id)
    {
        $report = Report::with(['user', 'category'])
            ->where('status', 'dipublikasikan')
            ->findOrFail($id);

        return view('reports.show', compact('report'));
    }



}
