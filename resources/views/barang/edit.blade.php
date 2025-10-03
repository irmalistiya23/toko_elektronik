@extends('layouts.sidebar')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/kategori.css') }}">
<h1>Edit Barang</h1>

<form action="{{ route('barang.update', $barang->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}">
    
    <label>Kategori</label>
    <select name="kategori_id">
        @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}" {{ $barang->kategori_id == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama_kategori }}
            </option>
        @endforeach
    </select>
    
    <label>Stok</label>
    <input type="number" name="stok" value="{{ $barang->stok }}">
    
    <label>Harga</label>
    <input type="number" name="harga" value="{{ $barang->harga }}">
    
    <button type="submit">Update</button>
</form>
@endsection
