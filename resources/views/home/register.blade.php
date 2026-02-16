@include('home.header')

<div class="container py-5">

    <h3 class="fw-bold mb-4 text-center">Customer Registration</h3>

    <form action="{{ route('customer_register') }}" method="POST">
        @csrf

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <h5 class="fw-bold mb-3">Personal Details</h5>
                        @if(session('message'))
							<div class="alert alert-success">
								{{ session('message') }}
							</div>
						@endif

                        <div class="row">
                            <!-- NAME -->
                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                @error('name')
									<small class="text-danger">{{ $message }}</small>
								@enderror
                            </div>

                            <!-- EMAIL -->
                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                 @error('email')
									<small class="text-danger">{{ $message }}</small>
								@enderror
                            </div>

                            <!-- PHONE -->
                            <div class="col-md-6 mb-3">
                                <label>Mobile Number</label>
                                <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number') }}" required>
                                 @error('mobile_number')
									<small class="text-danger">{{ $message }}</small>
								@enderror
                            </div>
                            <div class="col-md-6 mb-3">
								<label>Password</label>
								<input type="password" name="password" class="form-control" required>
								@error('password')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

                            <!-- STATE -->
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

                            <!-- CITY -->
                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                                @error('city')
									<small class="text-danger">{{ $message }}</small>
								@enderror
                                
                            </div>

                            <!-- ADDRESS -->
                            <div class="col-md-12 mb-3">
                                <label>Address</label>
                                <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                                 @error('address')
									<small class="text-danger">{{ $message }}</small>
								@enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 mt-3">
                            Register
                        </button>

                        <p class="text-muted text-center mt-2 mb-0" style="font-size: 13px;">
                            Your data is safe with us 🔒
                        </p>

                    </div>
                </div>

            </div>
        </div>

    </form>

</div>

@include('home.footer')
