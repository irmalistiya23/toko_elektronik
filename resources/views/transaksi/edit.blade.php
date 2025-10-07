<form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
    
    <label>Jumlah</label>
    <input type="number" name="jumlah" value="{{ $transaksi->jumlah }}" min="1">

    <button type="submit">Update Transaksi</button>
</form>
