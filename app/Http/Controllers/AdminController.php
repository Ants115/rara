<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Jurusan;

class AdminController extends Controller
{
    // 1. Tampilkan Halaman Manajemen Kuota & Waktu
    public function kuota()
    {
        // Ambil data Jurusan
        $jurusans = Jurusan::all();

        // Ambil data Pengaturan (Setting)
        // Kita gunakan pluck agar mudah dipanggil di view, misal: $settings['status_ppdb']
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.kuota', compact('jurusans', 'settings'));
    }

    // 2. Simpan Pengaturan Waktu (Periode)
    public function updateWaktu(Request $request)
    {
        // Validasi input
        $request->validate([
            'status_ppdb' => 'required',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
        ]);

        // Simpan ke database menggunakan updateOrCreate
        // Agar jika belum ada data, dia buat baru. Jika sudah ada, dia update.
        Setting::updateOrCreate(['key' => 'status_ppdb'], ['value' => $request->status_ppdb]);
        Setting::updateOrCreate(['key' => 'tgl_mulai'], ['value' => $request->tgl_mulai]);
        Setting::updateOrCreate(['key' => 'tgl_selesai'], ['value' => $request->tgl_selesai]);

        return redirect()->back()->with('success', 'Pengaturan waktu PPDB berhasil diperbarui!');
    }

    // 3. Tambah Jurusan Baru
    public function storeJurusan(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string',
            'kode' => 'required|string|unique:jurusans,kode', // Kode harus unik (RPL, TKJ)
            'kuota' => 'required|numeric'
        ]);

        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
            'kode' => strtoupper($request->kode), // Paksa huruf besar
            'kuota' => $request->kuota
        ]);

        return redirect()->back()->with('success', 'Jurusan baru berhasil ditambahkan!');
    }

    // 4. Update Kuota Jurusan yang sudah ada
    public function updateJurusan(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        
        $jurusan->update([
            'kuota' => $request->kuota
        ]);

        return redirect()->back()->with('success', 'Kuota jurusan berhasil diperbarui!');
    }
}