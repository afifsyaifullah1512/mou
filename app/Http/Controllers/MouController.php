<?php

namespace App\Http\Controllers;

use App\Models\Mou;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MouController extends Controller
{
    public function index()
    {
        $mous = Mou::with('category')
            ->orderByRaw("FIELD(status, 'active', 'inactive')")
            ->orderBy('valid_until')
            ->paginate(15);

        // Notifikasi: sisa <= 6 bulan
        $warningSoon = Mou::with('category')
            ->where('status', 'active')
            ->whereDate('valid_until', '>', now())
            ->whereDate('valid_until', '<=', now()->addMonths(6))
            ->orderBy('valid_until')
            ->get();

        // Notifikasi: sisa <= 3 bulan (critical)
        $criticalSoon = $warningSoon->filter(fn($m) => $m->is_critical);

        return view('mou.index', compact('mous', 'warningSoon', 'criticalSoon'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('mou.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Simpan file ke temp SEBELUM validasi supaya tidak hilang jika ada error
        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            // Validasi awal file saja (tipe & ukuran)
            if (!in_array($file->getMimeType(), ['application/pdf']) || $file->getSize() > 10240 * 1024) {
                return back()->withInput()->withErrors(['file' => 'File harus PDF dan maksimal 10 MB.']);
            }
            $tempPath = $file->store('mou-temp', 'local');
            $tempName = $file->getClientOriginalName();
            // Merge ke request agar ikut withInput()
            $request->merge(['_temp_path' => $tempPath, '_temp_name' => $tempName]);
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'valid_from'  => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'status'      => 'required|in:active,inactive',
            'notes'       => 'nullable|string',
        ], [
            'valid_until.after' => 'Tanggal akhir harus setelah tanggal mulai.',
        ]);

        $data = $request->only('title', 'category_id', 'valid_from', 'valid_until', 'status', 'notes');
        $data['created_by'] = Auth::id();

        // Ambil file: dari temp (re-submit) atau file baru yang sudah disimpan di atas
        $tempPath = $request->input('_temp_path');
        $tempName = $request->input('_temp_name');

        if ($tempPath && Storage::disk('local')->exists($tempPath)) {
            // Pindah dari temp ke public permanent
            $permanentPath = 'mou-files/' . Str::uuid() . '.pdf';
            Storage::disk('public')->put($permanentPath, Storage::disk('local')->get($tempPath));
            Storage::disk('local')->delete($tempPath);
            $data['file_path'] = $permanentPath;
            $data['file_name'] = $tempName;
        }

        Mou::create($data);

        return redirect()->route('mou.index')->with('success', 'MOU berhasil ditambahkan.');
    }

    public function edit(Mou $mou)
    {
        $categories = Category::orderBy('name')->get();
        return view('mou.edit', compact('mou', 'categories'));
    }

    public function update(Request $request, Mou $mou)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'valid_from'  => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'status'      => 'required|in:active,inactive',
            'notes'       => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only('title', 'category_id', 'valid_from', 'valid_until', 'status', 'notes');

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($mou->file_path) {
                Storage::disk('public')->delete($mou->file_path);
            }
            $file = $request->file('file');
            $path = $file->store('mou-files', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
        }

        $mou->update($data);

        return redirect()->route('mou.index')->with('success', 'MOU berhasil diperbarui.');
    }

    public function destroy(Mou $mou)
    {
        if ($mou->file_path) {
            Storage::disk('public')->delete($mou->file_path);
        }
        $mou->delete();
        return back()->with('success', 'MOU berhasil dihapus.');
    }

    public function download(Mou $mou)
    {
        if (!$mou->file_path || !Storage::disk('public')->exists($mou->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }
        return Storage::disk('public')->download($mou->file_path, $mou->file_name ?? 'mou.pdf');
    }

    public function viewPdf(Mou $mou)
    {
        if (!$mou->file_path || !Storage::disk('public')->exists($mou->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }
        $path    = Storage::disk('public')->path($mou->file_path);
        $name    = $mou->file_name ?? 'mou.pdf';
        return response()->file($path, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $name . '"',
        ]);
    }
}
