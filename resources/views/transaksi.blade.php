@extends('layouts.sidebar')

@section('content')
<h1 class="mb-4 text-center">Data Transaksi</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form method="GET" action="{{ route('transaksi') }}" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Cari nama barang atau tanggal transaksi..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">Cari</button>
</form>

<!-- Tambah Transaksi -->
<div class="text-end mb-3">
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahTransaksiModal">
        + Tambah Transaksi
    </button>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Aksi</th>
                <th>Terima/Tolak</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $transaksi)
            <tr>
                <td>{{ $loop->iteration + ($transaksis->currentPage() - 1) * $transaksis->perPage() }}</td>
                <td>{{ $transaksi->barang->nama_barang ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y') }}</td>
                <td>{{ $transaksi->jumlah }}</td>
                <td>Rp {{ number_format($transaksi->total_harga,0,',','.') }}</td>
                <td>
                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $transaksi->id }}">
                        Edit
                    </button>
                    <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</button>
                    </form>
                </td>
                <td>
                    @if($transaksi->status == 'pending')
                        <form action="{{ route('transaksi.accept', $transaksi->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Terima</button>
                        </form>
                        <form action="{{ route('transaksi.reject', $transaksi->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                        </form>
                    @elseif($transaksi->status == 'accepted')
                        <span class="badge bg-success">Diterima</span>
                    @else
                        <span class="badge bg-danger">Ditolak</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-3">
    {{ $transaksis->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahTransaksiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Barang</label>
                        <select name="barang_id" class="form-control" id="barangSelectTambah" required>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" data-harga="{{ $barang->harga }}">
                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" id="jumlahTambah" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga per Barang</label>
                        <input type="text" class="form-control" id="hargaTambah" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Total Harga</label>
                        <input type="text" class="form-control" id="totalTambah" readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
@foreach($transaksis as $transaksi)
<div class="modal fade" id="editModal{{ $transaksi->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Barang</label>
                        <select name="barang_id" class="form-control barangSelect" data-id="{{ $transaksi->id }}" required>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" data-harga="{{ $barang->harga }}" 
                                    {{ $transaksi->barang_id == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control jumlahInput" data-id="{{ $transaksi->id }}" 
                               value="{{ $transaksi->jumlah }}" min="1" max="{{ $transaksi->barang->stok }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga per Barang</label>
                        <input type="text" class="form-control hargaDisplay" data-id="{{ $transaksi->id }}" 
                               value="Rp {{ number_format($transaksi->barang->harga,0,',','.') }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Total Harga</label>
                        <input type="text" class="form-control totalDisplay" data-id="{{ $transaksi->id }}" 
                               value="Rp {{ number_format($transaksi->jumlah * $transaksi->barang->harga,0,',','.') }}" readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function(){

    // ==================== Modal Tambah ====================
    const barangSelectTambah = document.getElementById('barangSelectTambah');
    const jumlahTambah = document.getElementById('jumlahTambah');
    const hargaTambah = document.getElementById('hargaTambah');
    const totalTambah = document.getElementById('totalTambah');

    function hitungTambah() {
        const harga = parseFloat(barangSelectTambah.selectedOptions[0].dataset.harga) || 0;
        const jumlah = parseInt(jumlahTambah.value) || 0;
        hargaTambah.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);
        totalTambah.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga * jumlah);
    }

    barangSelectTambah.addEventListener('change', hitungTambah);
    jumlahTambah.addEventListener('input', hitungTambah);
    hitungTambah(); // init

    // ==================== Modal Edit ====================
    const barangs = @json($barangs);

    document.querySelectorAll('.jumlahInput').forEach(input => {
        const id = input.dataset.id;
        const jumlahInput = input;
        const barangSelect = document.querySelector('.barangSelect[data-id="'+id+'"]');
        const totalDisplay = document.querySelector('.totalDisplay[data-id="'+id+'"]');
        const hargaDisplay = document.querySelector('.hargaDisplay[data-id="'+id+'"]');

        function hitungEdit() {
            const jumlah = parseInt(jumlahInput.value) || 0;
            const barangId = parseInt(barangSelect.value);
            const barang = barangs.find(b => b.id === barangId);
            if(barang){
                hargaDisplay.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(barang.harga);
                totalDisplay.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(barang.harga * jumlah);
            }
        }

        jumlahInput.addEventListener('input', hitungEdit);
        barangSelect.addEventListener('change', hitungEdit);
        hitungEdit(); // init
    });

});
</script>
@endsection
