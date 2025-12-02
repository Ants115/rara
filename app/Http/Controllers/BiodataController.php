<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use App\Models\Setting; // Tambahan
use App\Models\Jurusan; // Tambahan
use Carbon\Carbon;      // Tambahan untuk Tanggal
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    public function index()
    {
        // --- 1. LOGIKA CEK PERIODE PPDB ---
        // Mengambil pengaturan dari database
        $status = Setting::where('key', 'status_ppdb')->value('value');
        $mulai  = Setting::where('key', 'tgl_mulai')->value('value');
        $selesai= Setting::where('key', 'tgl_selesai')->value('value');
        $sekarang = Carbon::now()->format('Y-m-d');

        // Cek 1: Apakah Admin menutup paksa?
        if ($status == 'tutup') {
            return view('user.ppdb_tutup', ['pesan' => 'Mohon Maaf, Pendaftaran sedang ditutup oleh Panitia.']);
        }

        // Cek 2: Apakah tanggalnya pas?
        if ($mulai && $sekarang < $mulai) {
            return view('user.ppdb_tutup', ['pesan' => 'Pendaftaran belum dibuka. Silakan kembali pada tanggal ' . Carbon::parse($mulai)->format('d F Y')]);
        }
        if ($selesai && $sekarang > $selesai) {
            return view('user.ppdb_tutup', ['pesan' => 'Pendaftaran sudah ditutup pada tanggal ' . Carbon::parse($selesai)->format('d F Y')]);
        }
        // --------------------------------

        $user = Auth::user();
        $is_verified_user = $user->is_verified; 
        $biodata = Biodata::where('user_id', $user->id)->first();
        
        // --- 2. AMBIL JURUSAN DARI DATABASE ---
        // Mengambil semua jurusan untuk ditampilkan di select option
        $jurusans = Jurusan::all(); 

        // Kirim variable $jurusans ke view
        return view('user.biodata', compact('is_verified_user', 'biodata', 'jurusans'));
    }

    public function store(Request $request)
    {
        // 1. VALIDASI DATA LENGKAP
        $validatedData = $request->validate([
            // A. Identitas Siswa
            'nisn' => 'required|numeric',
            'nik' => 'required|numeric',
            'no_kk' => 'required|numeric',
            'nama_lengkap' => 'required|string',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string',
            'no_hp_siswa' => 'required|numeric',
            'email_siswa' => 'nullable|email',
            
            // Detail Fisik & Keluarga
            'jenis_tinggal' => 'required|string',
            'anak_ke' => 'required|numeric',
            'jumlah_saudara' => 'required|numeric',
            'tinggi_badan' => 'nullable|numeric',
            'berat_badan' => 'nullable|numeric',

            // B. Alamat
            'alamat_jalan' => 'required|string',
            'rt_rw' => 'required|string',
            'desa_kelurahan' => 'required|string',
            'kecamatan' => 'required|string',
            'kabupaten_kota' => 'required|string',

            // C. Pendidikan
            'asal_sekolah' => 'required|string',
            'tahun_lulus' => 'required|numeric',
            'pilihan_jurusan' => 'required|string', // Nanti isinya Kode Jurusan (RPL, TKJ)
            'nilai_rata_rata' => 'nullable|numeric',
            'no_ijazah' => 'nullable|string',

            // D. Orang Tua (Ayah)
            'nama_ayah' => 'nullable|string',
            'status_ayah' => 'required|string',
            'pendidikan_ayah' => 'nullable|string',
            'pekerjaan_ayah' => 'nullable|string',

            // D. Orang Tua (Ibu)
            'nama_ibu' => 'nullable|string',
            'status_ibu' => 'required|string',
            'pendidikan_ibu' => 'nullable|string',
            'pekerjaan_ibu' => 'nullable|string',

            'penghasilan_ortu' => 'nullable|string',
            'no_hp_ortu' => 'nullable|numeric',

            // E. Data Wali (Opsional)
            'nama_wali' => 'nullable|string',
            'hubungan_wali' => 'nullable|string',
            'pekerjaan_wali' => 'nullable|string',
            'no_hp_wali' => 'nullable|numeric',

            // F. Upload Berkas
            'foto_siswa' => 'nullable|image|max:2048',
            'file_kk' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_ijazah' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_akta' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_sktm' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_prestasi' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_pernyataan' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $biodata = Biodata::where('user_id', Auth::id())->first();

        // 2. LOGIKA UPLOAD FILE
        $paths = [];
        $files = ['foto_siswa', 'file_kk', 'file_ijazah', 'file_akta', 'file_sktm', 'file_prestasi', 'file_pernyataan'];

        foreach ($files as $file) {
            if ($request->hasFile($file)) {
                if ($biodata && $biodata->$file) {
                    Storage::disk('public')->delete($biodata->$file);
                }
                $paths[$file] = $request->file($file)->store('uploads', 'public');
            } else {
                $paths[$file] = $biodata ? $biodata->$file : null;
            }
        }

        // 3. MERGE & SIMPAN
        $finalData = array_merge($validatedData, $paths, ['user_id' => Auth::id()]);

        Biodata::updateOrCreate(
            ['user_id' => Auth::id()],
            $finalData
        );

        return redirect()->route('user.biodata')->with('success', 'Biodata berhasil disimpan!');
    }

    // FUNGSI 1: Menampilkan Halaman Status
    public function checkStatus()
    {
        $user = Auth::user();
        $is_verified_user = $user->is_verified; 
        $biodata = Biodata::where('user_id', $user->id)->first();

        if(!$biodata) {
            return redirect()->route('user.biodata')->with('error', 'Silakan isi biodata terlebih dahulu.');
        }

        return view('user.status', compact('is_verified_user', 'biodata'));
    }

    // FUNGSI 2: Cetak Kartu Pendaftaran
    public function cetakBukti()
    {
        $biodata = Biodata::where('user_id', Auth::id())->firstOrFail();
        
        if ($biodata->status_pendaftaran != 'verified' && $biodata->status_pendaftaran != 'accepted') {
            return redirect()->back()->with('error', 'Berkas belum diverifikasi!');
        }

        return view('user.cetak_kartu', compact('biodata'));
    }
}