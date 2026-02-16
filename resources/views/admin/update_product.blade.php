@include('admin.header')

<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')

    <div class="col-md-10 p-4">
      <h3>Edit Product</h3>

      <div class="card mb-4">
        <div class="card-header">Update Product</div>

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

          <form method="POST"
                action="{{ route('products_update_save', $product->id) }}"
                enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
              <!-- Product Name -->
              <div class="col-md-6 mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $product->name) }}"
                       required>
              </div>

              <!-- SKU -->
              <div class="col-md-3 mb-3">
                <label class="form-label">SKU</label>
                <input type="text"
                       name="sku"
                       class="form-control"
                       value="{{ old('sku', $product->sku) }}">
              </div>

              <!-- Status -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>
            </div>

            <div class="row">
              <!-- Price -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Price</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       step="0.01"
                       value="{{ old('price', $product->price) }}"
                       required>
              </div>

              <!-- Discount Price -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Discount Price</label>
                <input type="number"
                       name="discount_price"
                       class="form-control"
                       step="0.01"
                       value="{{ old('discount_price', $product->discount_price) }}">
              </div>

              <!-- Minimum Quantity -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Minimum Qty</label>
                <input type="number"
                       name="minimum_quantity"
                       class="form-control"
                       value="{{ old('minimum_quantity', $product->minimum_quantity) }}">
              </div>

              <!-- Category -->
              <div class="col-md-3 mb-3">
                <label class="form-label">Category</label>
                @php
					$selectedCategories = explode(',', old('category_id', $product->category_id));
				@endphp
                <select id="category_id" name="category_id[]" class="form-select" multiple>
                  @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                      {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>
                      {{ $category->name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <!-- SEO Name -->
            <div class="mb-3">
              <label class="form-label">SEO URL (Slug)</label>
              <input type="text"
                     name="slug"
                     class="form-control"
                     value="{{ old('slug', $product->slug) }}">
            </div>

            <!-- Description -->
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description"
                        class="form-control"
                        rows="4">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Image -->
            <div class="mb-3">
              <label class="form-label">Product Image</label>
              <input type="file" name="image" class="form-control">

              @if($product->image)
                <div class="mt-2">
                  <img src="{{ asset('storage/'.$product->image) }}" height="80">
                </div>
              @endif
            </div> 
            <div class="mb-3 atrBtn">
              <button type="button" id="atrBtn" onclick="return addAtrbuteFormInpt()" class="btn btn-primary" >+ Add Attributes</button>
              @if($ProductAttributes)
			  @foreach($ProductAttributes as $ProductAttribute)
			  <div class="d-flex gap-2">
				  <input type="text" name="attr_name[]" placeholder="Enter Attribute Name (Eg. Size)"class="form-control w-50" value="{{ $ProductAttribute->attribute_name }}">
				  <input type="text" name="attr_value[]"  class="form-control w-50" value="{{ $ProductAttribute->attribute_value }}">
			  </div>
			  @endforeach
              @endif
            </div>
            

            <button class="btn btn-success">Update Product</button>
            <a href="{{ url('admin/product') }}" class="btn btn-secondary">Cancel</a>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
<script>
document.getElementById('category_id').addEventListener('mousedown', function(e) {
  e.preventDefault();
  const option = e.target;
  option.selected = !option.selected;
});


var inputCount = 0;
function addAtrbuteFormInpt(){
	var inptHtml = '<div class="d-flex gap-2"><input type="text" name="attr_name[]" placeholder="Enter Attribute Name (Eg. Size)"class="form-control w-50"><input type="text" name="attr_value[]" placeholder="Enter Attribute Value (Eg. M/L)" class="form-control w-50"></div>';
	//~ $('.atrBtn').after(inptHtml);
	$('.atrBtn').append(inptHtml);
}

</script>
