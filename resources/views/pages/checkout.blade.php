@extends('layouts.main')

@section('title', 'Checkout - DigiMart')

@section('content')

{{-- ❗ Prevent checkout if address is incomplete --}}
@if (!auth()->user()->address_line || !auth()->user()->city || !auth()->user()->province || !auth()->user()->zip)
<div class="alert alert-danger">
    Your delivery address is incomplete. Please update your profile first.
    <a href="/profile" class="fw-bold ms-1">Update Address</a>
</div>
@endif


<div class="container py-1">

    {{-- PAGE HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold" style="color:#2b2b2b;">Checkout</h2>
        <p class="text-muted" style="font-size:15px;">
            Review your selected items and proceed with secure payment.
        </p>
    </div>

    {{-- SAFE CHECK --}}
    @if(!isset($selectedItems) || count($selectedItems) === 0)
        <div class="alert alert-warning py-4 text-center shadow-sm border-0">
            You haven’t selected any items for checkout.
            <a href="/cart" class="fw-bold text-primary ms-2">Go back to Cart</a>
        </div>

    @else

    <div class="row g-4">

        {{-- LEFT — PAYMENT --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 p-4" style="border-radius:12px;">

                <h4 class="fw-bold mb-3" style="color:#2b2b2b;">Payment Method</h4>

                <p class="text-muted" style="font-size:14px;">
                    All transactions are secure and encrypted.
                </p>

                {{-- Only show PayPal if address is complete --}}
                @if (auth()->user()->address_line && auth()->user()->city && auth()->user()->province && auth()->user()->zip)

                    {{-- PAYPAL SDK --}}
                    <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID') }}&currency=USD"></script>

                    <div class="text-center mt-4 mb-2">
                        <div id="paypal-button-container"></div>

                        <script>
                            const subtotal = {{ $total }};
                            const delivery_fee = 15;
                            const grand_total = subtotal + delivery_fee;

                            paypal.Buttons({
                                createOrder: function (data, actions) {
                                    return actions.order.create({
                                        purchase_units: [{
                                            amount: {
                                                currency_code: "USD",
                                                value: grand_total.toFixed(2),
                                                breakdown: {
                                                    item_total: {
                                                        currency_code: "USD",
                                                        value: subtotal.toFixed(2)
                                                    },
                                                    shipping: {
                                                        currency_code: "USD",
                                                        value: delivery_fee.toFixed(2)
                                                    }
                                                }
                                            }
                                        }]
                                    });
                                },

                                onApprove: function (data, actions) {
                                    return actions.order.capture().then(function (details) {
                                        window.location.href =
                                            "/checkout/success?items={{ $selectedItems->pluck('id')->implode(',') }}";
                                    });
                                },

                                onCancel: function (data) {
                                    window.location.href = "/checkout/cancel";
                                }

                            }).render('#paypal-button-container');
                        </script>

                        <p class="text-muted small mt-2">
                            You’ll be redirected to PayPal to complete your payment.
                        </p>
                    </div>

                @else
                    <div class="alert alert-warning mt-3">
                        Please complete your delivery address to enable payment.
                        <a href="/profile" class="fw-bold ms-1">Update Now</a>
                    </div>
                @endif

            </div>
        </div>

        {{-- RIGHT — ORDER SUMMARY --}}
        <div class="col-lg-5">
            <div class="p-4 bg-white rounded shadow-sm">

                <h4 class="fw-bold mb-3">Order Summary</h4>

                {{-- ORDER ITEMS LIST --}}
                @foreach ($selectedItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <strong>{{ $item->product->name }}</strong><br>
                            <small>Qty: {{ $item->qty }}</small>
                        </div>
                        <span class="fw-semibold text-orange">
                            ${{ number_format($item->product->price * $item->qty, 2) }}
                        </span>
                    </div>
                @endforeach

                <hr>

                {{-- DELIVERY ADDRESS --}}
                <h6 class="fw-bold mb-2">Delivery Address</h6>
                <p class="text-muted" style="line-height: 1.4;">
                    {{ auth()->user()->address_line }}<br>
                    {{ auth()->user()->city }},
                    {{ auth()->user()->province }}
                    {{ auth()->user()->zip }}
                </p>

                <hr>

                {{-- DELIVERY FEE --}}
                @php $delivery_fee = 15; @endphp

                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Delivery Fee:</span>
                    <span>${{ number_format($delivery_fee, 2) }}</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong class="text-orange fs-5">
                        ${{ number_format($total + $delivery_fee, 2) }}
                    </strong>
                </div>

            </div>
        </div>

    </div>

    @endif

</div>

@endsection
