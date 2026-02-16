@include('admin.header')
<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')
    <div class="col-md-10 p-4">
      <h3>Products</h3>
       <div class="text-end">
		  <a  href="{{ url('admin/add_product') }}" class="btn btn-primary">Add Product</a>
	  </div>

      <div class="card">
        <div class="card-header">Products</div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Discount Price</th>
                <th>Image</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
				@foreach($products as $pr)
				  <tr>
					<td>{{ $pr->name }}</td>
					<td>{{ $pr->price }}</td>
					<td>{{ $pr->discount_price }}</td>
					<td><img width="150" height="150" src="{{ asset('storage/'.$pr->image) }}"></td>
					<td>
						<span class="badge bg-{{ $pr->status ? 'success' : 'secondary' }}">
						  {{ $pr->status ? 'Active' : 'Inactive' }}
						</span>
					</td>
					<td>
						<a href="{{ route('products_update_form', $pr->id) }}"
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
