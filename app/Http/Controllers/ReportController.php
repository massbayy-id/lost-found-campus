<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Menampilkan daftar barang ditemukan
    public function index(Request $request)
    {
        $reports = Report::with(['category', 'user'])
            ->where('report_type', 'ditemukan')
            ->whereIn('status', [
                'dipublikasikan',
                'menunggu_pengambilan'
            ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('item_name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('reports.index', compact(
            'reports',
            'categories'
        ));
    }

    // Menampilkan detail barang hilang maupun ditemukan
    public function show(Report $report)
    {
        $bolehDitampilkan =
            (
                $report->report_type === 'hilang' &&
                $report->status === 'dipublikasikan'
            ) ||
            (
                $report->report_type === 'ditemukan' &&
                in_array($report->status, [
                    'dipublikasikan',
                    'menunggu_pengambilan'
                ])
            );

        abort_unless($bolehDitampilkan, 404);

        return view('reports.show', compact('report'));
    }

    // Menampilkan formulir laporan
    public function create(string $type)
    {
        abort_unless(
            in_array($type, ['hilang', 'ditemukan']),
            404
        );

        $categories = Category::orderBy('name')->get();

        return view('reports.create', compact(
            'type',
            'categories'
        ));
    }

    // Menyimpan laporan ke database
    public function store(Request $request, string $type)
    {
        abort_unless(
            in_array($type, ['hilang', 'ditemukan']),
            404
        );

        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date|before_or_equal:today',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'contact_name' => 'required|string|max:255',

            // Nomor WhatsApp Indonesia
            'contact_info' => [
                'required',
                'string',
                'regex:/^(?:\+62|62|0)8[1-9][0-9]{7,11}$/',
            ],
        ], [
            'item_name.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'description.required' => 'Deskripsi barang wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'event_date.required' => 'Tanggal kejadian wajib diisi.',
            'event_date.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'contact_name.required' => 'Nama pelapor wajib diisi.',
            'contact_info.required' => 'Nomor WhatsApp wajib diisi.',
            'contact_info.regex' => 'Masukkan nomor WhatsApp Indonesia yang valid. Contoh: 081234567890.',
        ]);

        // Normalisasi nomor menjadi format 62
        $nomorWhatsApp = preg_replace(
            '/\D+/',
            '',
            $validated['contact_info']
        );

        if (str_starts_with($nomorWhatsApp, '0')) {
            $nomorWhatsApp = '62' . substr($nomorWhatsApp, 1);
        }

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('reports', 'public');
        }

        Report::create([
            'user_id' => null,
            'category_id' => $validated['category_id'],
            'report_type' => $type,
            'item_name' => $validated['item_name'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'event_date' => $validated['event_date'],
            'photo_path' => $photoPath,
            'contact_name' => $validated['contact_name'],
            'contact_info' => $nomorWhatsApp,

            'status' => $type === 'hilang'
                ? 'dipublikasikan'
                : 'menunggu_penyerahan',
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Laporan berhasil dikirim!');
    }
}
