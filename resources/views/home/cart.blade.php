@include('home.header')

<section class="py-5">
    <div class="container">

        <h3 class="fw-bold mb-4 text-center">🛒 Your Shopping Cart</h3>

        @if(session('cart'))
        <div class="row">

            <!-- CART ITEMS -->
            <div class="col-lg-8">

                @php $subtotal = 0; @endphp

                @foreach(session('cart') as $id => $item)
                    @php
                        $total = $item['price'] * $item['quantity'];
                        $subtotal += $total;
                    @endphp

                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">

                                <div class="col-md-2">
                                    <img src="{{ $item['image'] }}"
                                         class="img-fluid rounded">
                                </div>

                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-1">{{ $item['name'] }}</h6>
                                    <p class="text-muted mb-0">₹{{ $item['price'] }}</p>
                                </div>

                                <div class="col-md-3">
                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <input type="number"
                                               name="quantity"
                                               value="{{ $item['quantity'] }}"
                                               min="1"
                                               class="form-control text-center"
                                               onchange="this.form.submit()">
                                    </form>
                                </div>

                                <div class="col-md-2 fw-bold text-danger">
                                    ₹{{ $total }}
                                </div>

                                <div class="col-md-1 text-end">
                                    <a href="{{ route('cart.remove', $id) }}"
                                       class="btn btn-outline-danger btn-sm">
                                        ✕
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- SUMMARY -->
            @php
                $shipping = $subtotal > 2000 ? 0 : 150;
                $grandTotal = $subtotal + $shipping;
            @endphp

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 90px;">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Order Summary</h5>

                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong>₹{{ $subtotal }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>Shipping</span>
                            <strong>
                                @if($shipping == 0)
                                    <span class="text-success">FREE</span>
                                @else
                                    ₹{{ $shipping }}
                                @endif
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fs-5">
                            <span>Total</span>
                            <strong class="text-danger">₹{{ $grandTotal }}</strong>
                        </div>

                        <a href="{{ url('/checkout') }}" class="btn btn-dark w-100 mt-3">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>

        </div>
        @else
            <div class="text-center py-5">
                <h5>Your cart is empty 😔</h5>
                <a href="/" class="btn btn-dark mt-3">Continue Shopping</a>
            </div>
        @endif

    </div>
</section>
@include('home.footer')

