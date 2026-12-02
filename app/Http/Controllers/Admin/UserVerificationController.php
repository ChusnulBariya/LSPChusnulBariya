<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class UserVerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('nik', 'like', "%{$request->search}%");
            });
        }

        $users = $query->latest()->paginate(5)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function verify(User $user)
    {
        $user->update(['status' => 'verified']);

        ActivityLog::log('verify_user', "Memverifikasi akun pengguna: {$user->name} ({$user->email})", 'User', $user->id);

        return back()->with('success', "Akun {$user->name} berhasil diverifikasi.");
    }

    public function reject(User $user)
    {
        $user->update(['status' => 'rejected']);

        ActivityLog::log('reject_user', "Menolak akun pengguna: {$user->name} ({$user->email})", 'User', $user->id);

        return back()->with('success', "Akun {$user->name} telah ditolak.");
    }
}
