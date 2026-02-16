@include('admin.header')

<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')

    <div class="col-md-10 p-4">
      <h3>Add Product</h3>

      <div class="card mb-4">
        <div class="card-header">Add / Edit Product</div>
        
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

          <form method="POST" action="{{ url('admin/add_product') }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
              <!-- Product Name -->
              <div class="col-md-6 mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
					<div class="alert alert-danger">{{ $message }}</div>
				@enderror
              </div>

              <!-- SKU -->
              <div class="col-md-3 mb-3">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
                @error('sku')
					<div class="alert alert-danger">{{ $message }}</div>
				@enderror
              </div>

              <!-- Status -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="1">Active</option>
                  <option value="0">Inactive</option>
                </select>
              </div>
            </div>

            <div class="row">
              <!-- Price -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price') }}" required>
                @error('price')
					<div class="alert alert-danger">{{ $message }}</div>
				@enderror
              </div>

              <!-- Discount Price -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Discount Price</label>
                <input type="number" name="discount_price" class="form-control" step="0.01" value="{{ old('discount_price') }}" >
              </div>

              <!-- Minimum Quantity -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Minimum Qty</label>
                <input type="number" name="minimum_quantity" class="form-control" value="1" value="{{ old('min_qty') }}">
              </div>

              <!-- Category -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Category</label>
                <select name="category_id[]" class="form-select" id="category_id" multiple>
                  @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                  @endforeach
                </select>
                @error('category_id')
					<div class="alert alert-danger">{{ $message }}</div>
				@enderror
              </div>
            </div>

            <!-- SEO Name -->
            <div class="mb-3">
              <label class="form-label">SEO URL (Slug)</label>
              <input type="text" name="slug" class="form-control" placeholder="product-seo-name" value="{{ old('slug') }}">
              
            </div>

            <!-- Description -->
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4">
				  {{ old('description') }}
              </textarea>
            </div>

            <!-- Image -->
            <div class="mb-3">
              <label class="form-label">Product Image</label>
              <input type="file" name="image" class="form-control">
              @error('image')
				<div class="alert alert-danger">{{ $message }}</div>
			  @enderror
            </div>
            <div class="mb-3 atrBtn">
              <button type="button" id="atrBtn" onclick="return addAtrbuteFormInpt()" class="btn btn-primary"   >+ Add Attributes</button>
            </div>
            
            
            

            <button class="btn btn-primary">Save Product</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
<script>
//~ var inputCount = 0;
//~ function addAtrbuteFormInpt(){
	//~ var inptHtml = '<div class="d-flex gap-2"><input type="text" name="attr_name[]" placeholder="Enter Attribute Name (Eg. Size)"class="form-control w-50"><input type="text" name="attr_value[]" placeholder="Enter Attribute Value (Eg. M/L)" class="form-control w-50"></div>';
	//~ $('#atrBtn').after(inptHtml);
//~ }
document.getElementById('category_id').addEventListener('mousedown', function(e) {
e.preventDefault();
const option = e.target;
option.selected = !option.selected;
});


var inputCount = 0;
function addAtrbuteFormInpt(){
	var inptHtml = '<div class="d-flex gap-2"><input type="text" name="attr_name[]" placeholder="Enter Attribute Name (Eg. Size/Color)"class="form-control w-50"><input type="text" name="attr_value[]" placeholder="Enter Attribute Value (Eg. M/L)" class="form-control w-50"></div>';
	//~ $('.atrBtn').after(inptHtml);
	$('.atrBtn').append(inptHtml);
}

</script>
