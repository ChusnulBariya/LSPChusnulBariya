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
            ->latest('id')
            ->take(4)
            ->get();

        $latestBills = collect();
        if ($user->isMerchant()) {
            $latestBills = $user->payments()
                ->whereNotNull('bill_number')
                ->latest('due_date')
                ->latest('id')
                ->take(3)
                ->get();
        }

        $announcements = Announcement::published()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        return view('user.dashboard', compact('user', 'stats', 'recentComplaints', 'latestBills', 'announcements'));
    }
}
