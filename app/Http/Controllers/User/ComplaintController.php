<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\Market;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = auth()->user()->complaints()
            ->with(['category', 'market'])
            ->orderBy('id', 'asc')
            ->paginate(5)
            ->withQueryString();

        return view('user.complaints.index', compact('complaints'));
    }

    public function create()
    {
        $categories = ComplaintCategory::where('is_active', true)->get();

        return view('user.complaints.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:complaint_categories,id'],
            'target_market_name' => ['required', 'string', 'max:255'],
            'market_id' => ['nullable', 'exists:markets,id'],
            'description' => ['required', 'string'],
            'market_location' => ['nullable', 'string', 'max:255'],
            'incident_at' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:mp4,webm', 'max:102400'],
            'has_payment' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', 'required_if:has_payment,1', 'in:bank_transfer,cash,qris'],
            'bank_name' => ['nullable', 'required_if:payment_method,bank_transfer', 'string', 'max:100'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'payment_stall_number' => ['nullable', 'string', 'max:50'],
            'payment_proof' => ['nullable', 'required_if:has_payment,1', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'target_market_name.required' => 'Nama atau alamat pasar tujuan wajib diisi.',
            'target_market_name.max' => 'Nama atau alamat pasar tujuan maksimal 255 karakter.',
            'category_id.required' => 'Kategori pengaduan wajib dipilih.',
            'description.required' => 'Kronologi pengaduan wajib diisi.',
            'attachment.file' => 'Video dokumentasi tidak valid.',
            'attachment.mimes' => 'Video dokumentasi harus berformat MP4 atau WebM.',
            'attachment.max' => 'Ukuran video dokumentasi maksimal 100 MB.',
        ]);

        $attachmentPath = null;
        $attachmentOriginalName = null;
        $attachmentSize = null;
        $attachmentMimeType = null;

        if ($request->hasFile('attachment')) {
            $videoFile = $request->file('attachment');
            $attachmentPath = $videoFile->store('complaints/videos', 'local');
            $attachmentOriginalName = $videoFile->getClientOriginalName();
            $attachmentSize = $videoFile->getSize();
            $ext = strtolower($videoFile->getClientOriginalExtension());
            $attachmentMimeType = $ext === 'webm' ? 'video/webm' : 'video/mp4';
        }

        $complaint = Complaint::create([
            'user_id' => auth()->id(),
            'target_market_name' => $validated['target_market_name'],
            'market_id' => $validated['market_id'] ?? null,
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'market_location' => $validated['market_location'] ?? null,
            'incident_at' => $validated['incident_at'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_original_name' => $attachmentOriginalName,
            'attachment_size' => $attachmentSize,
            'attachment_mime_type' => $attachmentMimeType,
            'status' => 'pending',
        ]);

        if ($request->boolean('has_payment')) {
            $paymentProofPath = null;
            if ($request->hasFile('payment_proof')) {
                $paymentProofPath = $request->file('payment_proof')->store('payments/proofs', 'local');
            }

            Payment::create([
                'complaint_id' => $complaint->id,
                'payment_method' => $validated['payment_method'],
                'bank_name' => $validated['bank_name'] ?? null,
                'reference_number' => $validated['reference_number'] ?? null,
                'stall_number' => $validated['payment_stall_number'] ?? null,
                'payment_proof' => $paymentProofPath,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('user.complaints.index')
            ->with('success', 'Pengaduan berhasil diajukan! Nomor pengaduan: ' . $complaint->id);
    }

    public function show(Complaint $complaint)
    {
        if ($complaint->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        $complaint->load(['category', 'market', 'payment', 'handler']);
        return view('user.complaints.show', compact('complaint'));
    }

    public function getTypesByCategory(ComplaintCategory $category)
    {
        $types = $category->complaintTypes()
            ->where('is_active', true)
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'types' => $types,
            'requires_payment' => $category->requires_payment,
        ]);
    }
}
