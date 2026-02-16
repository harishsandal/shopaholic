@include('home.header')

<div class="container py-5">

    <h3 class="fw-bold mb-4 text-center">Customer Login</h3>

    <form action="{{ route('customer_login') }}" method="POST">
        @csrf

        <div class="row justify-content-center">
            <div class="col-lg-5">

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <h5 class="fw-bold mb-3">Login Details</h5>

                        {{-- Success message --}}
                        @if(session('message'))
                            <div class="alert alert-success">
                                {{ session('message') }}
                            </div>
                        @endif

                        {{-- Login error --}}
                        @if(session('login_error'))
                            <div class="alert alert-danger">
                                {{ session('login_error') }}
                            </div>
                        @endif

                        <div class="row">
                            <!-- EMAIL / MOBILE -->
                            <div class="col-md-12 mb-3">
                                <label>Email or Mobile Number</label>
                                <input type="text"
                                       name="login"
                                       class="form-control"
                                       value="{{ old('login') }}"
                                       required>
                                @error('login')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- PASSWORD -->
                            <div class="col-md-12 mb-3">
                                <label>Password</label>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       required>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 mt-3">
                            Login
                        </button>

                        <p class="text-muted text-center mt-2 mb-0" style="font-size: 13px;">
                            Secure login 🔒
                        </p>

                        <div class="text-center mt-3">
                            <a href="{{ route('customer_register') }}">
                                New customer? Register here
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </form>

</div>

@include('home.footer')
