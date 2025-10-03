<form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="{{ $transaksi->tanggal }}">

    <label>Jumlah</label>
    <input type="number" name="jumlah" value="{{ $transaksi->jumlah }}" min="1">

    <button type="submit">Update Transaksi</button>
</form>
