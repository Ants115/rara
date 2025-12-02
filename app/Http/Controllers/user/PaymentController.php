<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $biodata = $user->biodata;
        $major   = $biodata?->jurusan ?? $biodata?->major;
    
        // Kalau belum punya biodata atau belum ada jurusan, baru kita blok
        if (! $biodata || ! $major) {
            return redirect()->route('user.biodata')
                ->with('error', 'Lengkapi biodata dan pilih jurusan terlebih dahulu sebelum melakukan pembayaran.');
        }
    
        // Ambil / buat payment
        $payment = $user->payment;
    
        if (! $payment) {
            // ambil nominal dari kolom biaya jurusan
            $amount = $major->fee
                ?? $major->biaya
                ?? $major->biaya_pendaftaran
                ?? 0;
    
            $payment = Payment::create([
                'user_id' => $user->id,
                'amount'  => $amount,
                'status'  => Payment::STATUS_UNPAID,
            ]);
        }
    
        return view('user.payment.index', [
            'user'    => $user,
            'biodata' => $biodata,
            'major'   => $major,
            'payment' => $payment,
        ]);
    }

    public function storeMethod(Request $request)
    {
        $request->validate([
            'method' => 'required|in:cash,transfer',
        ]);

        $user    = Auth::user();
        $payment = $user->payment;

        if (! $payment) {
            return redirect()->route('user.payment.index')
                ->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $payment->update([
            'method' => $request->method,
            'status' => $request->method === Payment::METHOD_CASH
                ? Payment::STATUS_UNPAID
                : Payment::STATUS_WAITING,
        ]);

        return redirect()->route('user.payment.index')
            ->with('success', 'Metode pembayaran berhasil disimpan.');
    }

    public function uploadProof(Request $request)
    {
        $request->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user    = Auth::user();
        $payment = $user->payment;

        if (! $payment) {
            return redirect()->route('user.payment.index')
                ->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($payment->method !== Payment::METHOD_TRANSFER) {
            return redirect()->route('user.payment.index')
                ->with('error', 'Upload bukti hanya untuk metode transfer.');
        }

        // Hapus bukti lama
        if ($payment->proof_file) {
            Storage::disk('public')->delete($payment->proof_file);
        }

        // Simpan ke disk public supaya bisa diakses via asset('storage/...')
        $path = $request->file('proof')->store('payment_proofs', 'public');

        $payment->update([
            'proof_file' => $path,
            'status'     => Payment::STATUS_WAITING,
        ]);

        return redirect()->route('user.payment.index')
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}
