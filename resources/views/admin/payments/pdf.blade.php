<h3>Laporan Pembayaran PPDB</h3>

<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Metode</th>
            <th>Status</th>
            <th>Nominal</th>
            <th>Update</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($payments as $p)
            <tr>
                <td>{{ $p->user->name }}</td>
                <td>{{ optional(optional($p->user->biodata)->major)->name }}</td>
                <td>{{ $p->method }}</td>
                <td>{{ $p->status }}</td>
                <td>Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                <td>{{ $p->updated_at->format('d-m-Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
