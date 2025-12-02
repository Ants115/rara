<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user.biodata.jurusan', 'verifier']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        $payments = $query->latest()->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['user.biodata.jurusan', 'verifier']);

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment)
    {
        $payment->update([
            'status'      => Payment::STATUS_PAID,
            'paid_at'     => now(),
            'verified_by' => Auth::id(),
            'notes'       => null,
        ]);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran ditandai sebagai LUNAS.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        $payment->update([
            'status'      => Payment::STATUS_REJECTED,
            'verified_by' => Auth::id(),
            'notes'       => $request->notes,
        ]);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran telah DITOLAK.');
    }

    public function cashPaid(Payment $payment)
    {
        $payment->update([
            'method'      => Payment::METHOD_CASH,
            'status'      => Payment::STATUS_PAID,
            'paid_at'     => now(),
            'verified_by' => Auth::id(),
        ]);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran TUNAI ditandai sebagai LUNAS.');
    }

    public function report(Request $request)
    {
        $query = Payment::with(['user.biodata.jurusan']);

        // Filter jurusan berdasarkan kolom pilihan_jurusan di biodata
        if ($request->filled('jurusan')) {
            $query->whereHas('user.biodata', function ($q) use ($request) {
                $q->where('pilihan_jurusan', $request->jurusan);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('updated_at', [$request->from, $request->to]);
        }

        $payments = $query->orderBy('updated_at', 'desc')->get();

        return view('admin.payments.report', compact('payments'));
    }
}
