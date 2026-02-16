@include('home.header')
<style>
.product-img-zoom {
    position: relative;
    overflow: hidden;
    width: 100%;
    height: 450px;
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

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm">
               
                
                <div class="product-img-zoom rounded" style="background-image: url('{{ asset('storage/'.$product->image) }}')">
					<img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
				</div>

                
            </div>
        </div>
        <div class="col-md-7">
            <h3 class="fw-bold">{{ $product->name }}</h3>
            <p class="text-muted mb-1">SKU: {{ $product->sku }}</p>
			@if($product->discount_price > 0 && $product->discount_price != null &&  $product->discount_price !=  0.00)
			<h4 class="text-danger mb-3 old-price">
			 ₹{{ $product->price }}
			</h4>
			<h4 class="text-danger mb-3 new-price">
			 ₹{{ $product->discount_price }}
			</h4>
			@else
			<h4 class="text-danger mb-3">
			 ₹{{ $product->price }}
			</h4>
			@endif

            <p>{{ $product->description }}</p>
            <div class="mb-3">
                <label class="fw-bold">Size</label>
                <div class="d-flex gap-2 mt-2">
                    
                </div>
                <input type="hidden" id="selected-size">
            </div>
            <div class="mb-4">
                <label class="fw-bold">Quantity</label>
                <input type="number" id="qty" value="1" min="1"
                       class="form-control w-25 mt-1">
            </div>
            <button
                class="btn btn-dark btn-lg add-to-cart"
                data-id="{{ $product->id }}"
                data-sku="{{ $product->sku }}"
                data-name="{{ $product->name }}"
                data-price="{{ $product->price }}"
                data-image="{{ asset('storage/'.$product->image) }}"
            >
                Add to Cart
            </button>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#desc">
                        Description
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#info">
                        Additional Info
                    </button>
                </li>
            </ul>

            <div class="tab-content p-3 border border-top-0">
                <div class="tab-pane fade show active" id="desc">
                    {{ $product->description }}
                </div>
                <div class="tab-pane fade" id="info">
                    <ul>
						@if($ProductAttributes)
			            @foreach($ProductAttributes as $ProductAttribute)
                        <li>{{ $ProductAttribute->attribute_name }}: {{ $ProductAttribute->attribute_value }}</li>
                        @endforeach
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <h4 class="fw-bold mb-4">Related Products</h4>
        @foreach($relatedProducts as $rp)
            <div class="col-md-3 mb-4">
                <div class="card product-card">
                    <a href="{{ route('product_info',$rp->id) }}" style="text-decoration: none;">
                    <div class="card-body">
						<img src="{{ asset('storage/'.$rp->image) }}" class="card-img-top">
                        <h6>{{ $rp->name }}</h6>
                        @if($rp->discount_price > 0 && $rp->discount_price != null  &&  $rp->discount_price !=  0.00)
                        <span class="old-price">₹{{ $rp->price }}</span>
                        <span class="new-price">₹{{ $rp->discount_price }}</span>
                        @else
                        <span>₹{{ $rp->price }}</span>
                        @endif
                    </div>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

</div>

@include('home.footer')
<script>
document.querySelectorAll('.product-img-zoom').forEach(el => {
    el.addEventListener('mousemove', function (e) {
        const rect = this.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        this.style.backgroundPosition = `${x}% ${y}%`;
    });
});
</script>
