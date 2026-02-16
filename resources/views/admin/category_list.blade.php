@include('admin.header')
<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')
    <div class="col-md-10 p-4">
      <h3>Category</h3>
      
      <div class="text-end">
		  <a  href="{{ url('admin/category_add') }}" class="btn btn-primary">Add Category</a>
	  </div>

      <div class="card">
        <div class="card-header">Category</div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Image</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
				 @foreach($categories as $cat)
				<tr>
					<td>{{ $cat->name }}</td>
					<td>{{ $cat->slug }}</td>
					<td><img width="150" height="150" src="{{ asset('storage/'.$cat->image) }}"></td>
					<td>
						<span class="badge bg-{{ $cat->status ? 'success' : 'secondary' }}">
						  {{ $cat->status ? 'Active' : 'Inactive' }}
						</span>
					</td>
					<td>
						
						<a href="{{ route('products_update_form', $cat->id) }}"
							 class="btn btn-sm btn-warning">
							 Edit
						</a>
						
						<form action="{{ route('admin.category_delete', $cat->id) }}"
							  method="POST"
							  style="display:inline">
						  @csrf
						  @method('DELETE')
						  <button class="btn btn-sm btn-danger"
							onclick="return confirm('Delete this category?')">
							Delete
						  </button>
						</form>
						
						
						
						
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
