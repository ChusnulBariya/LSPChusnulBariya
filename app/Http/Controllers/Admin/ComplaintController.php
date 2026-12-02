<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'category', 'market']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('id', $request->search)
                  ->orWhere('target_market_name', 'like', "%{$request->search}%")
                  ->orWhere('market_location', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($qu) => $qu->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('category', fn($qc) => $qc->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('market', fn($qm) => $qm->where('name', 'like', "%{$request->search}%"));
            });
        }

        $complaints = $query->orderBy('id', 'asc')->paginate(5)->withQueryString();
        $categories = ComplaintCategory::where('is_active', true)->get();

        return view('admin.complaints.index', compact('complaints', 'categories'));
    }

    public function show(Complaint $complaint)
    {
        $complaint->load(['user', 'category', 'market', 'payment', 'handler']);
        return view('admin.complaints.show', compact('complaint'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        if ($complaint->isDecided()) {
            return back()->with('error', 'Pengaduan ini sudah diputuskan sebelumnya dan tidak dapat diubah kembali.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:accepted,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $complaint->admin_notes,
            'handled_by' => auth()->id(),
            'decided_at' => now(),
        ]);

        $label = $validated['status'] === 'accepted' ? 'Diterima' : 'Ditolak';
        ActivityLog::log('update_complaint_status', "Memutuskan pengaduan {$complaint->id} menjadi '{$label}'", 'Complaint', $complaint->id);

        return back()->with('success', "Keputusan pengaduan berhasil disimpan ({$label}).");
    }

    public function streamVideo(Complaint $complaint)
    {
        if (!$complaint->hasVideoAttachment() || !Storage::disk('local')->exists($complaint->attachment_path)) {
            abort(404, 'Video dokumentasi tidak ditemukan.');
        }

        $fullPath = Storage::disk('local')->path($complaint->attachment_path);

        return response()->file($fullPath, [
            'Content-Type' => $complaint->video_mime_type,
            'Content-Disposition' => 'inline; filename="' . addslashes($complaint->video_filename) . '"',
        ]);
    }
}
