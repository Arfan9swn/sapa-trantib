<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class AdminLoginController extends Controller
{
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password_hash)) {
            return back()
                ->withErrors(['email' => 'Kredensial admin tidak sesuai.'])
                ->withInput();
        }

        if (! in_array($user->role, ['admin', 'super_admin'])) {
            return back()
                ->withErrors(['email' => 'Akun ini tidak memiliki hak akses admin.'])
                ->withInput();
        }

        if ($user->email_verified_at === null) {
            return back()
                ->withErrors(['email' => 'Akun Anda masih menunggu verifikasi dari super admin.'])
                ->withInput();
        }

        $request->session()->put('auth_user_id', $user->user_id);
        $request->session()->put('auth_user_role', $user->role);
        $request->session()->put('auth_user_name', $user->username);
        $request->session()->put('auth_user_phone', $user->phone_number);
        $request->session()->regenerate();

        $user->update(['last_seen_at' => Carbon::now()]);

        SystemLog::record(
            'login',
            'users',
            $user->user_id,
            ['role' => $user->role, 'email' => $user->email],
            $user->user_id
        );

        return redirect()->intended(route('reports.admin'));
    }
}