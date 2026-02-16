@include('home.header')

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow border-0 text-center">
                    <div class="card-body py-5">

                        <div class="mb-4">
                            <span class="display-1 text-success">✔</span>
                        </div>

                        <h2 class="fw-bold text-success mb-3">
                            Order Placed Successfully!
                        </h2>

                        <p class="text-muted fs-5">
                            Thank you for your purchase 🎉
                        </p>

                        <div class="alert alert-light border mt-4">
                            <h5 class="mb-1">Order ID</h5>
                            <strong class="fs-4 text-dark">
                                #{{ $orderId }}
                            </strong>
                        </div>

                        <p class="text-muted mt-3">
                            We’ve received your order and will start processing it soon.
                        </p>

                        <div class="d-flex justify-content-center gap-3 mt-4">
                            <a href="{{ url('/') }}" class="btn btn-outline-dark">
                                Continue Shopping
                            </a>

                            <a href="{{ url('/orders/'.$orderId) }}" class="btn btn-dark">
                                View Order
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@include('home.footer')
