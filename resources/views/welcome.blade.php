@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="hero" style="background-image: url('{{ asset('images/hero_banner.jpg') }}');"></div>

<div class="container">
    <div class="hero-overlay">
        <p class="hero-text">
            Daishy Cake & Bakery adalah salah satu pelopor pertama dalam bisnis roti modern di Indonesia. Didirikan pada tahun 2023, Produk kami sehat, bergizi, dan terjangkau oleh semua orang.
        </p>
    </div>

    <div class="section-header">
        <h2>Produk Kami</h2>
    </div>

    <div class="product-grid">
        @foreach($products as $product)
        <div class="product-card">
            <div class="product-image">
                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('images/' . $product->image) }}" alt="{{ $product->name }}">
            </div>
            <div class="product-body">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">Rp. {{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="product-footer">
                    <a href="{{ url('/product/' . $product->id) }}" class="btn-detail">Detail</a>
                    <a href="{{ url('/add-to-cart/' . $product->id) }}" class="btn-tambah">
                        <i class="fas fa-shopping-cart"></i> Tambah
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
