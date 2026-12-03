<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('creator')->latest('published_at')->latest('id')->paginate(5)->withQueryString();
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:announcements,slug'],
            'content' => ['required', 'string'],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:102400'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'video.file' => 'File video pengumuman tidak valid.',
            'video.mimes' => 'Format video harus berupa MP4, MOV, atau WebM.',
            'video.max' => 'Ukuran video pengumuman maksimal 100 MB.',
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = !empty($validated['slug']) ? $validated['slug'] : $baseSlug;
        if (empty($validated['slug']) && Announcement::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . time();
        }
        $validated['slug'] = $slug;
        $validated['created_by'] = auth()->id();
        $validated['status'] = 'published';
        $validated['published_at'] = now();

        if ($request->hasFile('video')) {
            $validated['video_path'] = $request->file('video')->store('videos/announcements', 'public');
        }
        unset($validated['video']);

        $announcement = Announcement::create($validated);

        ActivityLog::log('create_announcement', "Membuat pengumuman: {$announcement->title}", 'Announcement', $announcement->id);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:announcements,slug,' . $announcement->id],
            'content' => ['required', 'string'],
            'status' => ['nullable', 'in:draft,published'],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:102400'],
            'remove_video' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'video.file' => 'File video pengumuman tidak valid.',
            'video.mimes' => 'Format video harus berupa MP4, MOV, atau WebM.',
            'video.max' => 'Ukuran video pengumuman maksimal 100 MB.',
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = !empty($validated['slug']) ? $validated['slug'] : $baseSlug;
        if (empty($validated['slug']) && Announcement::where('slug', $slug)->where('id', '!=', $announcement->id)->exists()) {
            $slug = $baseSlug . '-' . time();
        }
        $validated['slug'] = $slug;
        $validated['status'] = $validated['status'] ?? 'published';

        if ($validated['status'] === 'published' && !$announcement->published_at) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        }

        if ($request->hasFile('video')) {
            if ($announcement->video_path && Storage::disk('public')->exists($announcement->video_path)) {
                Storage::disk('public')->delete($announcement->video_path);
            }
            $validated['video_path'] = $request->file('video')->store('videos/announcements', 'public');
        } elseif ($request->boolean('remove_video')) {
            if ($announcement->video_path && Storage::disk('public')->exists($announcement->video_path)) {
                Storage::disk('public')->delete($announcement->video_path);
            }
            $validated['video_path'] = null;
        }

        unset($validated['video'], $validated['remove_video']);

        $announcement->update($validated);

        ActivityLog::log('update_announcement', "Mengupdate pengumuman: {$announcement->title}", 'Announcement', $announcement->id);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $title = $announcement->title;

        if ($announcement->video_path && Storage::disk('public')->exists($announcement->video_path)) {
            Storage::disk('public')->delete($announcement->video_path);
        }

        $announcement->delete();

        ActivityLog::log('delete_announcement', "Menghapus pengumuman: {$title}", 'Announcement', null);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
