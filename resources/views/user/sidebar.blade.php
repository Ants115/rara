{{-- resources/views/user/sidebar.blade.php --}}

<li class="pc-item {{ request()->routeIs('user.biodata') ? 'active' : '' }}">
    <a href="{{ route('user.biodata') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-id-badge"></i></span>
        <span class="pc-mtext">Isi Biodata</span>
    </a>
</li>

<li class="pc-item {{ request()->routeIs('user.status') ? 'active' : '' }}">
    <a href="{{ route('user.status') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-list-check"></i></span>
        <span class="pc-mtext">Status Seleksi</span>
    </a>
</li>

<li class="pc-item {{ request()->routeIs('user.payment.*') ? 'active' : '' }}">
    <a href="{{ route('user.payment.index') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
        <span class="pc-mtext">Pembayaran</span>
    </a>
</li>

<li class="pc-item {{ request()->routeIs('user.daftar_ulang') ? 'active' : '' }}">
    <a href="{{ route('user.daftar_ulang') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-file-text"></i></span>
        <span class="pc-mtext">Daftar Ulang</span>
    </a>
</li>
