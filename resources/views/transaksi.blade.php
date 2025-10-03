@extends('layouts.sidebar')

@section('content')
<h1>Data Transaksi</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Tombol Tambah Transaksi -->
<button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahTransaksiModal">
    + Tambah Transaksi
</button>

<div class="table-wrapper">
    <table id="transaksi-table" class="display nowrap" style="width:100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $transaksi)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $transaksi->barang->nama_barang ?? '-' }}</td>
                <td>{{ $transaksi->tanggal }}</td>
                <td>{{ $transaksi->jumlah }}</td>
                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                <td>
                    <button type="button" class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $transaksi->id }}">
                        Edit
                    </button>
                    <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah Transaksi -->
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
                        <select name="barang_id" class="form-control" required>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama_barang }} (Stok: {{ $barang->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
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

<!-- Modal Edit Transaksi -->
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
                        <select name="barang_id" class="form-control barang-select" data-id="{{ $transaksi->id }}" required>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ $transaksi->barang_id == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ $transaksi->tanggal }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control jumlah-input" data-id="{{ $transaksi->id }}" value="{{ $transaksi->jumlah }}" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label>Total Harga</label>
                        <input type="text" class="form-control total-harga-display" data-id="{{ $transaksi->id }}" value="{{ number_format($transaksi->total_harga,0,',','.') }}" readonly>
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
$(document).ready(function() {
    $('#transaksi-table').DataTable({
        responsive: true,
        scrollX: true,
        pageLength: 5,
        lengthMenu: [5,10,25,50],
    });

    const barangs = @json($barangs);

    $('.jumlah-input').on('input', function(){
        const id = $(this).data('id');
        const modal = $('#editModal'+id);
        const jumlah = parseInt($(this).val()) || 0;
        const barangId = modal.find('.barang-select').val();
        const barang = barangs.find(b => b.id == barangId);
        if(barang){
            modal.find('.total-harga-display').val(new Intl.NumberFormat('id-ID').format(jumlah * barang.harga));
        }
    });

    $('.barang-select').on('change', function(){
        const id = $(this).data('id');
        const modal = $('#editModal'+id);
        const jumlah = parseInt(modal.find('.jumlah-input').val()) || 0;
        const barangId = $(this).val();
        const barang = barangs.find(b => b.id == barangId);
        if(barang){
            modal.find('.total-harga-display').val(new Intl.NumberFormat('id-ID').format(jumlah * barang.harga));
        }
    });
});
</script>
@endsection
