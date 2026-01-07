@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 50px;">
    
    <div class="section-header">
        <h2>Manual Aplikasi</h2>
    </div>

    <div style="background: white; padding: 30px; border-radius: 8px; border: 1px solid #ddd; line-height: 1.6; color: #555;">
        <h3 style="color: #ff9aa2; margin-bottom: 20px;">Panduan Cara Memesan</h3>
        
        <div style="margin-bottom: 30px;">
            <h4 style="color: #333;">1. Pilih Produk</h4>
            <p>Jelajahi halaman <strong>Home</strong> atau <strong>Produk</strong> untuk melihat katalog kue kami. Klik tombol <strong>Detail</strong> untuk melihat rincian produk atau klik tombol <strong>Tambah</strong> untuk langsung memasukkan ke keranjang.</p>
        </div>

        <div style="margin-bottom: 30px;">
            <h4 style="color: #333;">2. Kelola Keranjang</h4>
            <p>Klik ikon keranjang di pojok kanan atas untuk melihat item yang telah Anda pilih. Di halaman keranjang, Anda dapat mengubah jumlah item atau menghapus produk yang tidak diinginkan.</p>
        </div>

        <div style="margin-bottom: 30px;">
            <h4 style="color: #333;">3. Checkout</h4>
            <p>Setelah yakin dengan pesanan Anda, klik tombol <strong>Checkout</strong> di halaman keranjang. Pesanan Anda akan diproses oleh sistem kami.</p>
        </div>

        <div style="background-color: #fff0f5; padding: 15px; border-radius: 5px; border-left: 4px solid #ff9aa2;">
            <strong>Catatan:</strong> Pastikan Anda telah memeriksa kembali pesanan Anda sebelum melakukan Checkout. Hubungi layanan pelanggan kami jika Anda mengalami kesulitan.
        </div>
    </div>

</div>
@endsection
