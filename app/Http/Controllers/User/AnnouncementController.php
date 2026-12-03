<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::published()
            ->with('creator')
            ->latest('published_at')
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        return view('user.announcements.index', compact('announcements'));
    }

    public function show(Announcement $announcement)
    {
        if ($announcement->status !== 'published' || !$announcement->published_at || $announcement->published_at->isFuture()) {
            abort(404);
        }

        $announcement->load('creator');

        return view('user.announcements.show', compact('announcement'));
    }
}
