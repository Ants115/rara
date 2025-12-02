<?php

namespace App\Http\Middleware;

use App\Models\Payment;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPayment
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $payment = $user->payment;

        // Wajib punya payment dan status = paid
        if (! $payment || $payment->status !== Payment::STATUS_PAID) {
            return redirect()
                ->route('user.payment.index')
                ->with('error', 'Silakan selesaikan pembayaran terlebih dahulu.');
        }

        return $next($request);
    }
}
