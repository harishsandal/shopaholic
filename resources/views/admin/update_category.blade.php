@include('admin.header')

<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')

    <div class="col-md-10 p-4">
		@if(session('success'))
		  <div class="alert alert-success alert-dismissible fade show" role="alert">
			{{ session('success') }}
			<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
		  </div>
		@endif
      <h3>Add Category</h3>

      <div class="card mb-4">
        <div class="card-header">Edit Category</div>
        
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

          <form method="POST" action="{{ url('admin/category_update/'.$category->id ) }}" enctype="multipart/form-data">
			@csrf

            <div class="row">
			  <div class="col-md-6 mb-3">
                <label class="form-label">Parent Category</label>
                <select name="parent_id" class="form-control" multiple>
                  <option value="">— No Parent —</option>

				  @foreach($categories as $cat)
					<option value="{{ $cat->id }}" {{ $category->id == $cat->id ? 'selected' : '' }} >{{ $cat->name }}</option>
				  @endforeach
				  
				  
				  
				  </select>
                @error('parent_id')
					<div class="alert alert-danger">{{ $message }}</div>
				@enderror
              </div>
				
				
              <!-- Category Name -->
              <div class="col-md-6 mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" value="{{ $category->name }}">
                @error('name')
					<div class="alert alert-danger">{{ $message }}</div>
				@enderror
              </div>

                          
            
            </div>

            <!-- SEO Name -->
            <div class="mb-3">
              <label class="form-label">SEO URL (Slug)</label>
              <input type="text" name="slug" class="form-control" placeholder="category-seo-name" value="{{ $category->slug }}">
              @error('slug')
				<div class="alert alert-danger">{{ $message }}</div>
			  @enderror
            </div>

            <!-- Description -->
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
              @error('description')
				<div class="alert alert-danger">{{ $message }}</div>
			  @enderror
            </div>

            <!-- Image -->
            <div class="mb-3">
              <label class="form-label">Category Image</label>
              <input type="file" name="image" class="form-control">
              @if($category->image != "")
              <img width="150" height="150" src="{{ asset('storage/'.$category->image) }}">
              @else
              @endif
              <input type="hidden" name="old_image" class="form-control" value="{{ $category->image }}">
            </div>
            
            
            <!-- Status -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>

            
            
            

            <button class="btn btn-primary">Save Category</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
