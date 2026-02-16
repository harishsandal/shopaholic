@include('home.header')

<style>
.product-img-zoom {
    position: relative;
    overflow: hidden;
    width: 100%;
    height: 250px;
    background-repeat: no-repeat;
    background-size: 200%;
    cursor: zoom-in;
}

.product-img-zoom img {
    width: 100%;
    height: 100%;
    transition: opacity 0.3s;
}

.product-img-zoom:hover img {
    opacity: 0;
}

.product-img-zoom:hover {
    background-position: center;
}
.product-img-zoom {
    background-size: 220%;
}

</style>

<div class="container py-5">
    <div class="mb-4">
        @foreach($breadCrumbs as $breadCrumb)
        
        <a href="{{ $breadCrumb->url }}">{{ $breadCrumb->name }}</a>
         @if($loop->count == 1)
         
         @else
           @if($loop->last)
           
           @else
           / 
           @endif
         
          
         @endif
        
         
        @endforeach
    </div>

    <div class="row">

        <!-- LEFT FILTER SIDEBAR -->
        <div class="col-md-3">
            <form method="GET" action="">
                <div class="card mb-4">
                    <div class="card-header fw-bold">
                        Filters
                    </div>

                    <div class="card-body">

                        <!-- PRICE FILTER -->
                        <div class="mb-3">
                            <h6>Price</h6>
                            <input type="number" name="min_price" class="form-control mb-2"
                                   placeholder="Min Price" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" class="form-control"
                                   placeholder="Max Price" value="{{ request('max_price') }}">
                        </div>

                        <!-- DISCOUNT FILTER -->
                        <div class="mb-3">
                            <h6>Discount</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="discount"
                                       value="1" {{ request('discount') ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    Only Discounted Products
                                </label>
                            </div>
                        </div>

                        <!-- SORT BY -->
                        <div class="mb-3">
                            <h6>Sort By</h6>
                            <select name="sort" class="form-select">
                                <option value="">Default</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                    Price: Low to High
                                </option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                    Price: High to Low
                                </option>
                            </select>
                        </div>

                        <button class="btn btn-dark w-100">Apply Filters</button>

                    </div>
                </div>
            </form>
        </div>

        <!-- PRODUCT LIST -->
        <div class="col-md-9">
            <div class="row">
                @forelse($products as $product)
                    <div class="col-md-4 mb-4">
                        <a href="{{ route('product_info',$product->id) }}" style="text-decoration: none;">
                            <div class="card product-card h-100">
                                
                                <div class="product-img-zoom"
									 style="background-image: url('{{ asset('storage/'.$product->image) }}')">
									<img src="{{ asset('storage/'.$product->image) }}" alt="">
								</div>
                                
                                <div class="card-body">
                                    <h6>{{ $product->name }}</h6>

                                    @if($product->discount_price > 0)
                                        <span class="old-price">₹{{ $product->price }}</span>
                                        <span class="new-price">₹{{ $product->discount_price }}</span>
                                    @else
                                        <span>₹{{ $product->price }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <p>No products found</p>
                @endforelse
            </div>

            <!-- PAGINATION -->
            {{ $products->appends(request()->query())->links() }}
        </div>

    </div>
</div>

@include('home.footer')
<script>
document.querySelectorAll('.product-img-zoom').forEach(img => {
    img.addEventListener('mousemove', function (e) {
        const rect = this.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        this.style.backgroundPosition = `${x}% ${y}%`;
    });
});
</script>
