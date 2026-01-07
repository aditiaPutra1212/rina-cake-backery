@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    
    <div class="section-header">
        <h2>Detail produk</h2>
    </div>

    <div class="product-detail-container">
        <!-- Left: Image -->
        <div class="detail-image">
            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('images/' . $product->image) }}" alt="{{ $product->name }}">
        </div>

        <!-- Right: Details -->
        <div class="detail-info">
            <table class="detail-table">
                <tr>
                    <td class="label-col">Nama</td>
                    <td class="value-col">{{ $product->name }}</td>
                </tr>
                <tr>
                    <td class="label-col">Harga</td>
                    <td class="value-col">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label-col">Deskripsi</td>
                    <td class="value-col">{{ $product->description }}</td>
                </tr>
                <tr>
                    <td class="label-col">Jumlah</td>
                    <td class="value-col">
                        <input type="number" value="1" min="1" class="qty-input">
                    </td>
                </tr>
            </table>

            <div class="detail-actions">
                <a href="{{ route('add.to.cart', $product->id) }}" class="btn-add-cart">
                    <i class="fas fa-shopping-cart"></i> Tambahkan ke Keranjang
                </a>
                <a href="{{ url('/products') }}" class="btn-back">
                    Kembali Belanja
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
