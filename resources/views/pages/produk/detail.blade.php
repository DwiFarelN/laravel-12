@extends('layouts.master')

@section('content')
    <h1>Product</h1>
    <p>Detail Produk kami.</p>
    

    <div class="card">
        <div class="card-header">
            Detail Produk
        </div>

        <div class="card-body">
            <img src="https://placehold.co/600x400" class="img-fluid" alt="...">
            <p>Nama Produk : {{$data_produk->nama_produk}} </p>    
            <p>Harga : {{$data_produk->harga}}</p>    
            <p>Deskripsi : {{$data_produk->deskripsi_produk}} </p>    
            <p>Kategori : Handphone </p>    
            <p>stok : Tersedia 10</p>
            <a href="/product" class="btn btn-primary">Kembali ke produk</a>  
        </div>
    </div>
@endsection
