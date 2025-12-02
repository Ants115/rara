<h4>Kwitansi Pembayaran PPDB</h4>

<p>Nama: {{ $payment->user->name }}</p>
<p>Jurusan: {{ optional(optional($payment->user->biodata)->major)->name }}</p>
<p>Nominal: Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
<p>Status: LUNAS</p>
<p>Tanggal: {{ now()->format('d-m-Y H:i') }}</p>

<button onclick="window.print()" class="btn btn-primary">Print Kwitansi</button>
    