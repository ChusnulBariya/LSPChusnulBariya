<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Complaint;
use App\Models\Payment;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'pending_users' => User::where('role', 'user')->where('status', 'pending')->count(),
            'total_merchants' => User::where('user_type', 'merchant')->count(),
            'total_visitors' => User::where('user_type', 'visitor')->count(),
            'total_complaints' => Complaint::count(),
            'pending_complaints' => Complaint::where('status', 'pending')->count(),
            'accepted_complaints' => Complaint::where('status', 'accepted')->count(),
            'rejected_complaints' => Complaint::where('status', 'rejected')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),

            // Ringkasan Pembayaran
            'total_bills' => Payment::whereNotNull('bill_number')->count(),
            'unpaid_bills' => Payment::whereNotNull('bill_number')->where('status', 'unpaid')->count(),
            'pending_bill_verifications' => Payment::where('status', 'pending')->count(),
            'verified_bills' => Payment::whereIn('status', ['verified', 'approved'])->count(),
        ];

        $recentActivities = ActivityLog::with('user')
            ->latest('created_at')
            ->take(10)
            ->get();

        $recentComplaints = Complaint::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentActivities', 'recentComplaints'));
    }
}
