<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower(trim($request->email));

        $donor = DB::table('tbl_donors')
            ->whereRaw('LOWER(donor_email) = ?', [$email])
            ->first();

        $buyer = DB::table('tbl_buyers')
            ->whereRaw('LOWER(buyer_email) = ?', [$email])
            ->first();

        $account = $donor ?? $buyer;

        if (!$account) {
            return back()->withErrors([
                'email' => 'No account found with this email address.'
            ]);
        }

        $token = Str::random(64);

        DB::table('surplus_password_resets')
            ->where('email', $email)
            ->delete();

        DB::table('surplus_password_resets')->insert([
            'email' => $email,
            'token' => hash('sha256', $token),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $email,
        ]);

        try {
            Mail::raw(
                "Hello,\n\nWe received a request to reset your Surplus+ password.\n\nClick the link below to reset your password:\n\n"
                . $resetUrl .
                "\n\nThis link expires in 60 minutes.\n\nIf you did not request this, please ignore this email.\n\nRegards,\nSurplus+ Team",
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('Surplus+ Password Reset');
                }
            );
        } catch (\Exception $e) {
            DB::table('surplus_password_resets')
                ->where('email', $email)
                ->delete();

            return back()->withErrors([
                'email' => 'Unable to send reset email. Please check mail configuration.'
            ]);
        }

        return back()->with(
            'status',
            'Password reset link has been sent to your email.'
        );
    }
}
