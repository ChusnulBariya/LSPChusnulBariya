<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total' => $user->complaints()->count(),
            'pending' => $user->complaints()->where('status', 'pending')->count(),
            'accepted' => $user->complaints()->where('status', 'accepted')->count(),
            'rejected' => $user->complaints()->where('status', 'rejected')->count(),
        ];

        $recentComplaints = $user->complaints()
            ->with('category')
            ->orderBy('id', 'asc')
            ->take(5)
            ->get();

        $announcements = Announcement::published()
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('user.dashboard', compact('user', 'stats', 'recentComplaints', 'announcements'));
    }

    public function showAnnouncement(Announcement $announcement)
    {
        if ($announcement->status !== 'published' || !$announcement->published_at || $announcement->published_at->isFuture()) {
            abort(404);
        }

        $announcement->load('creator');

        return view('user.announcements.show', compact('announcement'));
    }
}
