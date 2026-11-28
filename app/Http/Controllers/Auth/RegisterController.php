<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:15'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'user_type' => ['required', 'in:merchant,visitor'],
            'stall_number' => ['nullable', 'required_if:user_type,merchant', 'string', 'max:50'],
            'market_zone' => ['nullable', 'string', 'max:100'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'user_type' => $validated['user_type'],
            'status' => 'pending',
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'stall_number' => $validated['stall_number'] ?? null,
            'market_zone' => $validated['market_zone'] ?? null,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu verifikasi administrator.');
    }
}
