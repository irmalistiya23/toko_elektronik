@extends('layouts.sidebar')

@section('content')
<h1 class="mb-4 text-center">Daftar Barang</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(!empty($notifs))
    @foreach($notifs as $notif)
        <div class="alert alert-info alert-dismissible fade show text-center" role="alert">
            {{ $notif }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endforeach
@endif

@if($errors->any())
    <div class="alert alert-danger text-center">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Search -->
<form method="GET" action="{{ route('user.barang') }}" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Cari nama barang..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">Cari</button>
</form>

<!-- Tabel Barang -->
<div class="table-responsive">
    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $b)
            <tr>
                <td>{{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}</td>
                <td>{{ $b->nama_barang }}</td>
                <td>{{ $b->stok }}</td>
                <td>Rp {{ number_format($b->harga,0,',','.') }}</td>
                <td>
                    <!-- Detail -->
                    <button 
                        type="button" 
                        class="btn btn-warning btn-sm detailBtn"
                        data-bs-toggle="modal" 
                        data-bs-target="#detailBarangModal"
                        data-id="{{ $b->id }}"
                        data-nama="{{ $b->nama_barang }}"
                        data-deskripsi="{{ $b->deskripsi ?? '-' }}"
                        data-foto="{{ $b->foto ? asset('poto/' . $b->foto) : asset('poto/placeholder.png') }}"
                        data-harga="{{ $b->harga }}"
                        data-stok="{{ $b->stok }}">
                        Detail
                    </button>

                    <!-- Beli -->
                    <button 
                        type="button" 
                        class="btn btn-success btn-sm beliBtn"
                        data-bs-toggle="modal" 
                        data-bs-target="#tambahTransaksiModal"
                        data-id="{{ $b->id }}"
                        data-nama="{{ $b->nama_barang }}"
                        data-harga="{{ $b->harga }}"
                        data-stok="{{ $b->stok }}">
                        Beli
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">Barang tidak tersedia.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-3">
    {{ $barangs->links('pagination::bootstrap-5') }}
</div>

<!-- MODAL DETAIL BARANG -->
<div class="modal fade" id="detailBarangModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex">
                <div class="me-3">
                    <img id="detailFotoBarang" src="" alt="Foto Barang" class="img-fluid" style="max-width: 200px;">
                </div>
                <div class="detail-barang">
                    <h4 id="detailNamaBarangText">Nama Barang</h4>
                    <p id="detailDeskripsiBarang">Deskripsi barang di sini.</p>
                    <p id="detailHargaBarang" class="harga">Rp 100.000</p>
                </div>
            </div>
            <div class="modal-footer">
                <button 
                    type="button" 
                    class="btn btn-success btn-sm beliDariDetailBtn"
                    data-bs-toggle="modal" 
                    data-bs-target="#tambahTransaksiModal">
                    Beli
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL BELI -->
<div class="modal fade" id="tambahTransaksiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('user.beli') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Beli Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Barang</label>
                        <input type="text" class="form-control" id="namaBarang" readonly>
                        <input type="hidden" name="barang_id" id="barangId">
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" id="jumlahTambah" min="1" value="1" required>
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
                    <button type="submit" class="btn btn-primary">Beli</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function(){
    const detailBtns = document.querySelectorAll('.detailBtn');
    const beliBtns = document.querySelectorAll('.beliBtn');
    const beliDariDetailBtn = document.querySelector('.beliDariDetailBtn');

    const barangId = document.getElementById('barangId');
    const namaBarang = document.getElementById('namaBarang');
    const jumlahTambah = document.getElementById('jumlahTambah');
    const hargaTambah = document.getElementById('hargaTambah');
    const totalTambah = document.getElementById('totalTambah');

    // Detail Modal
    detailBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('detailNamaBarangText').textContent = this.dataset.nama;
            document.getElementById('detailDeskripsiBarang').textContent = this.dataset.deskripsi;
            document.getElementById('detailFotoBarang').src = this.dataset.foto || '{{ asset("poto/placeholder.png") }}';
            document.getElementById('detailHargaBarang').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(this.dataset.harga);

            // Simpan data untuk tombol beli di detail
            beliDariDetailBtn.dataset.id = this.dataset.id;
            beliDariDetailBtn.dataset.nama = this.dataset.nama;
            beliDariDetailBtn.dataset.harga = this.dataset.harga;
            beliDariDetailBtn.dataset.stok = this.dataset.stok;
        });
    });

    // Beli dari tabel
    function isiModalBeli(btn){
        const id = btn.dataset.id;
        const nama = btn.dataset.nama;
        const harga = parseFloat(btn.dataset.harga);
        const stok = parseInt(btn.dataset.stok);

        barangId.value = id;
        namaBarang.value = `${nama} (Stok: ${stok})`;
        jumlahTambah.value = 1;
        hargaTambah.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);
        hargaTambah.dataset.harga = harga;
        totalTambah.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);
    }

    beliBtns.forEach(btn => {
        btn.addEventListener('click', function(){ isiModalBeli(this); });
    });

    // Beli dari tombol di modal detail
    beliDariDetailBtn.addEventListener('click', function(){
        isiModalBeli(this);
        // tutup modal detail
        const detailModal = bootstrap.Modal.getInstance(document.getElementById('detailBarangModal'));
        detailModal.hide();
    });

    // Hitung total & cek stok
    jumlahTambah.addEventListener('input', function(){
        const stok = parseInt(namaBarang.value.match(/\(Stok: (\d+)\)/)?.[1] || 0);
        let jumlah = parseInt(jumlahTambah.value);
        const harga = parseFloat(hargaTambah.dataset.harga) || 0;

        if (jumlah > stok) {
            jumlah = stok;
            jumlahTambah.value = stok;

            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-dismissible fade show text-center';
            alertDiv.role = 'alert';
            alertDiv.innerHTML = 'Jumlah beli melebihi stok! Stok tersedia: ' + stok +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            document.querySelector('h1').after(alertDiv);
            setTimeout(() => { bootstrap.Alert.getOrCreateInstance(alertDiv).close(); }, 4000);
        }

        totalTambah.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga * jumlah);
    });

    // Auto-close alert session
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(a => {
        const bsAlert = new bootstrap.Alert(a);
        setTimeout(() => { bsAlert.close(); }, 4000);
    });
});
</script>
@endsection