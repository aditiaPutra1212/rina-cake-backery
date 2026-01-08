@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 80px;">
    
    <div class="section-header">
        <h2>Checkout</h2>
    </div>

    <h3 style="color: #555; margin-bottom: 15px; font-weight: 500; font-size: 18px;">Daftar Pesanan</h3>

    <table class="checkout-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama</th>
                <th style="width: 25%;">Harga</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 20%;">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; $no = 1; @endphp
            @if(session('cart'))
                @foreach(session('cart') as $id => $details)
                    @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; @endphp
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $details['name'] }}</td>
                        <td>Rp.{{ number_format($details['price'], 0, ',', '.') }}</td>
                        <td>{{ $details['quantity'] }}</td>
                        <td>Rp.{{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: right; padding-top: 20px; border-bottom: none;">
                    <div style="font-weight: bold; font-size: 16px; color: #333;">Grand Total = {{ number_format($total, 0, ',', '.') }}</div>
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="checkout-alert-green">
        Pastikan Pesanan Anda Sudah Benar
    </div>

    <div class="checkout-alert-yellow">
        isi Form dibawah ini
    </div>

    <form style="max-width: 100%;">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">Nama</label>
            <input type="text" value="daishy" class="form-control" style="background: #e9ecef;" readonly>
        </div>

        <div class="form-group-row">
            <div class="form-group">
                <label>Provinsi</label>
                <input type="text" placeholder="Provinsi" class="form-control">
            </div>
            <div class="form-group">
                <label>Kota</label>
                <input type="text" placeholder="Kota" class="form-control">
            </div>
        </div>

        <div class="form-group-row">
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" placeholder="Alamat" class="form-control">
            </div>
            <div class="form-group">
                <label>Kode Pos</label>
                <input type="text" placeholder="Kode Pos" class="form-control">
            </div>
        </div>

        <div class="checkout-actions" style="margin-top: 30px; display: flex; gap: 10px;">
            <a href="{{ url('/checkout-success') }}" class="btn-order">
                <i class="fas fa-shopping-cart"></i> Order Sekarang
            </a>
            <a href="{{ url('/cart') }}" class="btn-cancel">
                Cancel
            </a>
        </div>
    </form>

</div>
@endsection
