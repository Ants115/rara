<!DOCTYPE html>
<html>
<head>
    <title>Kartu Pendaftaran - {{ $biodata->nama_lengkap }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .card { border: 2px solid #000; padding: 20px; width: 600px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { font-size: 20px; font-weight: bold; }
        .title { font-size: 18px; font-weight: bold; margin-top: 5px; text-transform: uppercase; }
        .content { display: flex; }
        .foto { width: 150px; height: 180px; background: #ddd; border: 1px solid #000; margin-right: 20px; }
        .foto img { width: 100%; height: 100%; object-fit: cover; }
        .data table { width: 100%; }
        .data td { padding: 5px; vertical-align: top; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <div class="card">
        <div class="header">
            <div class="logo">SMK SEJAHTERA</div>
            <div class="title">Kartu Bukti Pendaftaran PPDB 2025</div>
        </div>

        <div class="content">
            <div class="foto">
                @if($biodata->foto_siswa)
                    <img src="{{ asset('storage/' . $biodata->foto_siswa) }}" alt="Foto">
                @else
                    <br><br><center>Foto</center>
                @endif
            </div>
            <div class="data">
                <table>
                    <tr>
                        <td width="100"><strong>No. Daftar</strong></td>
                        <td>: {{ $biodata->id }}/PPDB/2025</td>
                    </tr>
                    <tr>
                        <td><strong>NISN</strong></td>
                        <td>: {{ $biodata->nisn }}</td>
                    </tr>
                    <tr>
                        <td><strong>Nama</strong></td>
                        <td>: <strong>{{ strtoupper($biodata->nama_lengkap) }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Asal Sekolah</strong></td>
                        <td>: {{ $biodata->asal_sekolah }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jurusan</strong></td>
                        <td>:
                            {{ $biodata->jurusan->nama_jurusan
                                ?? $biodata->jurusan->nama
                                ?? ' - ' }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>: <span style="border:1px solid black; padding: 2px 5px;">TERVERIFIKASI</span></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            <p>Sidoarjo, {{ date('d F Y') }}</p>
            <br><br><br>
            <p>( Panitia PPDB )</p>
        </div>

        <div style="margin-top: 20px; font-size: 12px; text-align: center; font-style: italic;">
            *Simpan kartu ini sebagai bukti pendaftaran yang sah.
        </div>
    </div>
</body>
</html>
