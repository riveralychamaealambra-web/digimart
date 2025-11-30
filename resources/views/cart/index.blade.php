@extends('layouts.main')

@section('title', 'Your Cart - DigiMart')

@section('content')
<div class="container py-1">

    <h2 class="fw-bold mb-4" style="color:#2b2b2b; font-size:34px;">
        Your Shopping Cart
    </h2>

    {{-- IF EMPTY --}}
    @if($items->isEmpty())
        <div class="text-center py-5">
            <h4 class="text-muted mb-3">Your cart is empty.</h4>

            <a href="/shop"
               class="btn btn-warning px-4 py-2 fw-bold"
               style="border-radius:6px; background:#ff8800; border:none;">
                Shop Now
            </a>
        </div>

    @else

    {{-- SELECT ALL --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <input type="checkbox" id="selectAll">
            <label for="selectAll" class="ms-2">Select All</label>
        </div>

        <h5 class="fw-bold">
            Total Selected:
            <span id="selectedTotal" style="color:#ff8800;">$0.00</span>
        </h5>

    </div>

    {{-- CART TABLE --}}
    <div class="table-responsive shadow-sm rounded">
        <table class="table align-middle">

            <thead style="background:#f8f9fa;">
                <tr>
                    <th width="5%"></th>
                    <th width="40%">Product</th>
                    <th width="15%">Price</th>
                    <th width="15%">Qty</th>
                    <th width="15%">Total</th>
                    <th width="10%" class="text-center">Remove</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($items as $item)
                <tr>

                    {{-- CHECKBOX --}}
                    <td>
                        <input type="checkbox"
                               class="item-checkbox"
                               data-id="{{ $item->id }}"
                               data-price="{{ $item->product->price }}"
                               data-qty="{{ $item->qty }}">
                    </td>

                    {{-- PRODUCT INFO --}}
                    <td>
                        <div class="d-flex align-items-center">

                            {{-- ✅ FIXED IMAGE PATH --}}
                            <img src="{{ asset($item->product->image) }}"
                                 class="me-3"
                                 style="width:70px; height:70px; object-fit:contain;">

                            <div>
                                <h6 class="mb-1 fw-semibold">{{ $item->product->name }}</h6>
                                <small class="text-muted">{{ $item->category_name }}</small>

                            </div>

                        </div>
                    </td>

                    {{-- PRICE --}}
                    <td style="color:#ff8800; font-weight:600;">
                        ${{ number_format($item->product->price, 2) }}
                    </td>

                    {{-- QTY --}}
                    <td>
                        <input type="number"
                               class="form-control text-center qty-input"
                               data-id="{{ $item->id }}"
                               value="{{ $item->qty }}"
                               min="1"
                               style="width:75px; height:42px; border-radius:6px;">
                    </td>

                    {{-- LINE TOTAL --}}
                    <td class="fw-bold item-total"
                        data-id="{{ $item->id }}">
                        ${{ number_format($item->product->price * $item->qty, 2) }}
                    </td>

                    {{-- REMOVE --}}
                    <td class="text-center">
                        <a href="{{ route('cart.remove', $item->id) }}"
                           class="btn btn-danger btn-sm"
                           style="border-radius:50%; width:32px; height:32px; font-size:18px;">
                            ×
                        </a>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    {{-- CHECKOUT SELECTED --}}
    <div class="text-end mt-4">
        <a href="#"
           id="checkoutBtn"
           class="btn btn-warning btn-lg px-5 py-2 fw-bold disabled"
           style="border-radius:8px; pointer-events:none; background:#ff8800; border:none;">
            Checkout Selected
        </a>
    </div>

    @endif

</div>


{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectedTotal = document.getElementById('selectedTotal');
    const checkoutBtn = document.getElementById('checkoutBtn');

    function updateSelectedTotal() {
        let total = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                const id = cb.dataset.id;
                const price = parseFloat(cb.dataset.price);
                const qty = parseInt(document.querySelector(`.qty-input[data-id="${id}"]`).value);
                total += price * qty;
            }
        });

        selectedTotal.textContent = "$" + total.toFixed(2);

        checkoutBtn.classList.toggle('disabled', total === 0);
        checkoutBtn.style.pointerEvents = total > 0 ? "auto" : "none";
    }

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateSelectedTotal();
    });

    checkboxes.forEach(cb =>
        cb.addEventListener('change', updateSelectedTotal)
    );

   document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('change', function () {

        let id = this.dataset.id;
        let qty = Math.max(1, this.value);
        this.value = qty;

        const price = parseFloat(document.querySelector(`.item-checkbox[data-id="${id}"]`).dataset.price);

        document.querySelector(`.item-total[data-id="${id}"]`).textContent =
            "$" + (price * qty).toFixed(2);

        // ⭐ UPDATE CHECKBOX QTY VALUE
        document.querySelector(`.item-checkbox[data-id="${id}"]`).dataset.qty = qty;

        updateSelectedTotal();

        // update DB
        fetch(`/cart/update/${id}`, {
            method: 'POST',
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ qty: qty })
        });

    });
});


    checkoutBtn.addEventListener('click', function (e) {
        e.preventDefault();

        let selected = [];

        checkboxes.forEach(cb => {
            if (cb.checked) selected.push(cb.dataset.id);
        });

        if (selected.length > 0) {
            window.location.href = "/checkout?items=" + selected.join(",");
        }
    });

});
</script>

@endsection
