<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'request' => $request,
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed',
                \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        $email = strtolower(trim($request->email));

        $reset = DB::table('surplus_password_resets')
            ->where('email', $email)
            ->first();

        if (
            !$reset ||
            !hash_equals($reset->token, hash('sha256', $request->token)) ||
            now()->diffInMinutes($reset->created_at) > 60
        ) {
            return back()->withErrors([
                'email' => 'Invalid or expired password reset link.'
            ]);
        }

        $donor = DB::table('tbl_donors')
            ->whereRaw('LOWER(donor_email) = ?', [$email])
            ->first();

        $buyer = DB::table('tbl_buyers')
            ->whereRaw('LOWER(buyer_email) = ?', [$email])
            ->first();

        $account = $donor ?? $buyer;

        if (!$account) {
            return back()->withErrors([
                'email' => 'Account not found.'
            ]);
        }

        DB::table('tbl_logins')
            ->where('login_id', $account->login_id)
            ->update([
                'password' => Hash::make($request->password),
                'updated_at' => now(),
            ]);

        DB::table('surplus_password_resets')
            ->where('email', $email)
            ->delete();

        return redirect()->route('login')
            ->with('status', 'Your password has been reset successfully. Please log in.');
    }
}
