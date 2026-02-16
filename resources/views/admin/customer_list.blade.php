@include('admin.header')
<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')
    <div class="col-md-10 p-4">
      <h3>Customers</h3>
       <div class="text-end">
		  <a  href="{{ url('admin/add_customer') }}" class="btn btn-primary">Add Customer</a>
	  </div>

      <div class="card">
        <div class="card-header">Customers</div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile Number</th>
                <th>City</th>
                <th>State</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
				@foreach($customers as $customer)
				  <tr>
					<td>{{ $customer->name }}</td>
					<td>{{ $customer->email }}</td>
					<td>{{ $customer->mobile_number }}</td>
					<td>{{ $customer->city }}</td>
					<td>{{ $customer->state }}</td>
					<td>
						<span class="badge bg-{{ $customer->status ? 'success' : 'secondary' }}">
						  {{ $customer->status ? 'Active' : 'Inactive' }}
						</span>
					</td>
					<td>
						<a href="{{ route('edit_customer_form', $customer->id) }}"
							 class="btn btn-sm btn-warning">
							 Edit
						</a>
					</td>
				  </tr>
                 @endforeach           
                 
            
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
@include('admin.footer')
