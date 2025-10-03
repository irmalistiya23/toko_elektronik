@extends('layouts.sidebar')

@section('content')
<h1>Data Transaksi</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Tombol Tambah Barang -->
<button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahBarangModal">
    + Tambah Barang
</button>

<div class="table-wrapper">
    <table id="transaksi-table" class="display nowrap" style="width:100%">
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($barangs as $barang)
            <tr>
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->kategori->nama_kategori }}</td>
                <td>{{ $barang->stok }}</td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                <td>
                    <button type="button" class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $barang->id }}">
                        Edit
                    </button>
                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Tambah Barang Baru -->
            <div class="modal fade" id="tambahBarangModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('barang.store') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Barang Baru</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Kode Barang</label>
                                    <input type="text" name="kode_barang" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori_id" class="form-control" required>
                                        @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Harga</label>
                                    <input type="number" name="harga" class="form-control" required>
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
            <div class="modal fade" id="editModal{{ $barang->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Barang</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required>
                                </div>
                                <div class="mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori_id" class="form-control" required>
                                        @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" {{ $barang->kategori_id == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" value="{{ $barang->stok }}" required>
                                </div>
                                <div class="mb-3">
                                    <label>Harga</label>
                                    <input type="number" name="harga" class="form-control" value="{{ $barang->harga }}" required>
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
        </tbody>
    </table>
</div>

<script>
$(document).ready(function() {
    $('#transaksi-table').DataTable({
        responsive: true,
        scrollX: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
    });

    const barangs = @json($barangs);

    // Auto-update total harga
    $('.jumlah-input').on('input', function() {
        const id = $(this).data('id');
        const modal = $('#editModal'+id);
        const jumlah = parseInt($(this).val()) || 0;
        const barangId = modal.find('.barang-select').val();
        const barang = barangs.find(b => b.id == barangId);
        if(barang){
            modal.find('.total-harga-display').val(new Intl.NumberFormat('id-ID').format(jumlah * barang.harga));
        }
    });

    $('.barang-select').on('change', function() {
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