<?php

namespace App\Http\Controllers;

use App\Models\AcademicMaterial;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AcademicController extends Controller
{
    private function getProfile(): SchoolProfile
    {
        return SchoolProfile::first() ?? new SchoolProfile();
    }

    public function index(Request $request)
    {
        $profile = $this->getProfile();
        $query = AcademicMaterial::published()->with('user');

        if ($request->filled('grade') && $request->grade !== 'semua') {
            $query->where(function ($q) use ($request) {
                $q->where('grade', $request->grade)
                  ->orWhere('grade', 'Semua Kelas');
            });
        }

        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%')
                  ->orWhereHas('user', function ($uq) use ($request) {
                      $uq->where('name', 'like', '%' . $request->q . '%');
                  });
            });
        }

        $materials = $query->paginate(9)->withQueryString();
        $availableSubjects = AcademicMaterial::published()->distinct()->pluck('subject');

        return view('pages.akademik.index', compact('profile', 'materials', 'availableSubjects'));
    }

    public function show(string $slug)
    {
        $profile = $this->getProfile();
        $material = AcademicMaterial::published()->where('slug', $slug)->with('user')->firstOrFail();
        $relatedMaterials = AcademicMaterial::published()
            ->where('id', '!=', $material->id)
            ->where('subject', $material->subject)
            ->take(3)
            ->get();

        return view('pages.akademik.show', compact('profile', 'material', 'relatedMaterials'));
    }

    public function download(int $id)
    {
        $material = AcademicMaterial::published()->findOrFail($id);

        if (!$material->pdf_file) {
            return back()->with('error', 'Berkas PDF untuk materi ini belum tersedia.');
        }

        // Increment download counter
        $material->increment('download_count');

        $filePath = $material->pdf_file;

        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->download($filePath, $material->title . '.pdf');
        }

        // Fallback if full url or custom path
        if (file_exists(public_path($filePath))) {
            return response()->download(public_path($filePath), $material->title . '.pdf');
        }

        return back()->with('error', 'Berkas fisik tidak ditemukan di penyimpanan server.');
    }

    public function viewPdf(int $id)
    {
        $material = AcademicMaterial::published()->findOrFail($id);

        if (!$material->pdf_file) {
            abort(404, 'Berkas PDF untuk materi ini belum tersedia.');
        }

        $filePath = $material->pdf_file;

        if (Storage::disk('public')->exists($filePath)) {
            $fullPath = Storage::disk('public')->path($filePath);
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"'
            ]);
        }

        if (file_exists(public_path($filePath))) {
            return response()->file(public_path($filePath), [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"'
            ]);
        }

        abort(404, 'Berkas fisik PDF tidak ditemukan di server.');
    }

    public function uploadEditorImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials/editor-images', 'public');
            return response()->json([
                'location' => '/storage/' . ltrim($path, '/'),
            ]);
        }

        return response()->json(['error' => 'Gagal mengunggah gambar.'], 400);
    }
}
