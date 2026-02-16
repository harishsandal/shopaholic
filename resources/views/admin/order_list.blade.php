@include('admin.header')
<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')
    <div class="col-md-10 p-4">
      <h3>Orders</h3>
       <!--div class="text-end">
		  <a  href="#" class="btn btn-primary">Orders</a>
	  </div -->

      <div class="card">
        <div class="card-header">Orders</div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light">
              <tr>
                <th>Order ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile Number</th>
                <th>City</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
				@foreach($orders as $order)
				  <tr>
					<td>{{ $order->id }}</td>
					<td>{{ $order->name }}</td>
					<td>{{ $order->email }}</td>
					<td>{{ $order->mobile_number }}</td>
					<td>{{ $order->city }}</td>
					<td>{{ $order->total }}</td>
					<td>
						<span class="badge bg-{{ $order->status ? 'success' : 'secondary' }}">
						  {{ $order->status ? 'Active' : 'Inactive' }}
						</span>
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
