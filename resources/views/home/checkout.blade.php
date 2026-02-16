@include('home.header')

<div class="container py-5">

    <h3 class="fw-bold mb-4">Checkout</h3>

    <form action="{{ route('save_order')}}" method="POST">
        @csrf

        <div class="row">
            <!-- BILLING -->
            <div class="col-lg-7">

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Billing Details</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control"  value="{{ old('name', $customer->name ?? '') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('name', $customer->email ?? '') }}"  required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('name', $customer->mobile_number ?? '') }}"  required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>State</label>
                               <select name="state" class="form-control" required>
									<option value="">Select State</option>
									@foreach($states as $state)
										<option value="{{ $state->name }}">{{ $state->name }}</option>
									@endforeach
							   </select>
							    @error('state')
									<small class="text-danger">{{ $message }}</small>
								@enderror

                            </div>

                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('name', $customer->city ?? '') }}"  required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Address</label>
                                <textarea name="address" class="form-control" rows="3" required>
                               {{ old('name', $customer->address ?? '') }}
                                </textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
             @if(session('cart'))
            <!-- ORDER SUMMARY -->
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 sticky-top" style="top: 90px;">
                    <div class="card-body">

                        <h5 class="fw-bold mb-3">Your Order</h5>

                        @php
                            $subtotal = 0;
                        @endphp

                        @foreach(session('cart') as $item)
                            @php
                                $line = $item['price'] * $item['quantity'];
                                $subtotal += $line;
                            @endphp

                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                                <span>₹{{ $line }}</span>
                            </div>
                        @endforeach

                        @php
                            $shipping = $subtotal > 2000 ? 0 : 150;
                            $total = $subtotal + $shipping;
                        @endphp

                        <hr>

                        <div class="d-flex justify-content-between">
                            <strong>Subtotal</strong>
                            <strong>₹{{ $subtotal }}</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <strong>Shipping</strong>
                            <strong>
                                @if($shipping == 0)
                                    FREE
                                @else
                                    ₹{{ $shipping }}
                                @endif
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fs-5">
                            <strong>Total</strong>
                            <strong class="text-danger">₹{{ $total }}</strong>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 mt-3">
                            Place Order
                        </button>

                        <p class="text-muted text-center mt-2 mb-0" style="font-size: 13px;">
                            Secure checkout 🔒
                        </p>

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
    </form>

</div>
@include('home.footer')
