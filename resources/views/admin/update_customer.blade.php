@include('admin.header')

<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')

    <div class="col-md-10 p-4">

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <h3>
      Edit Customer
      </h3>

      <div class="card mb-4">
        <div class="card-header">
          Edit Customer
        </div>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="card-body">

          
            
            <form method="POST" action="{{ route('update_customer',$customer->id) }}">
            @csrf

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') != '' ? old('name') : $customer->name }}"
                       required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') != '' ? old('email') : $customer->email }}"
                       required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Mobile Number</label>
                <input type="text"
                       name="mobile_number"
                       class="form-control"
                       value="{{ old('mobile_number') != '' ? old('mobile_number') : $customer->mobile_number }}"
                       required>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">State</label>
                <select name="state" class="form-control" required>
					<option value="">Select State</option>
					@foreach($states as $state)
						<option value="{{ $state->name }}">{{ $state->name }}</option>
					@endforeach
				</select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">City</label>
                <input type="text"
                       name="city"
                       class="form-control"
                       value="{{ old('city') != '' ? old('city') : $customer->city }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Address</label>
              <textarea name="address"
                        class="form-control"
                        rows="3">{{ old('address') != '' ? old('address') : $customer->address }}</textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">
                Password
              </label>
              <input type="password" name="password" class="form-control">
            </div>

            <button class="btn btn-primary">
              Save Customer
            </button>

          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
