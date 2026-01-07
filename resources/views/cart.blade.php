@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="section-header" style="margin-top: 30px;">
        <h2>Keranjang</h2>
    </div>

    <!-- Wrapper Card -->
    <div class="cart-card">
        
        <table class="cart-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left;">
                    <th style="width: 50px;">No</th>
                    <th style="width: 150px;">Image</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th style="width: 15%;">Qty</th>
                    <th>SubTotal</th>
                    <th style="width: 180px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; $no = 1; @endphp
                @if(session('cart'))
                    @foreach(session('cart') as $id => $details)
                        @php $total += $details['price'] * $details['quantity'] @endphp
                        <tr data-id="{{ $id }}" style="border-bottom: 1px solid #eee;">
                            <td>{{ $no++ }}</td>
                            <td>
                                <img src="{{ Str::startsWith($details['image'], 'http') ? $details['image'] : asset('images/' . $details['image']) }}" style="width: 80px; height: auto; border-radius: 4px; display: block;"/>
                            </td>
                            <td>{{ $details['name'] }}</td>
                            <td>Rp.{{ number_format($details['price'], 0, ',', '.') }}</td>
                            <td>
                                <input type="number" value="{{ $details['quantity'] }}" class="quantity update-cart" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"/>
                            </td>
                            <td>Rp.{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                            <td class="actions">
                                <button class="update-cart-btn" style="background: #f0ad4e; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 4px;">Update</button>
                                <button class="remove-from-cart" style="background: #d9534f; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 4px;">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 50px;">Keranjang belanja Anda kosong.</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Footer Card Section -->
        <div class="cart-footer">
            <div class="cart-total-text">
                Grand Total - Rp.{{ number_format($total, 0, ',', '.') }}
            </div>
            <a href="{{ url('/') }}" class="btn-cart-continue">Lanjutkan Belanja</a>
            <a href="{{ url('/checkout') }}" class="btn-cart-checkout">Checkout</a>
        </div>

    </div>

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">
  
    $(".update-cart-btn").click(function (e) {
        e.preventDefault();
  
        var ele = $(this);
  
        $.ajax({
            url: '{{ route('update.cart') }}',
            method: "patch",
            data: {
                _token: '{{ csrf_token() }}', 
                id: ele.parents("tr").attr("data-id"), 
                quantity: ele.parents("tr").find(".quantity").val()
            },
            success: function (response) {
               window.location.reload();
            }
        });
    });
  
    $(".remove-from-cart").click(function (e) {
        e.preventDefault();
  
        var ele = $(this);
  
        if(confirm("Are you sure want to remove?")) {
            $.ajax({
                url: '{{ route('remove.from.cart') }}',
                method: "DELETE",
                data: {
                    _token: '{{ csrf_token() }}', 
                    id: ele.parents("tr").attr("data-id")
                },
                success: function (response) {
                    window.location.reload();
                }
            });
        }
    });
  
</script>
@endsection
