@include('home.header')
<div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

        

        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f" class="d-block w-100">
            <div class="carousel-caption">
                <h2 class="fw-bold">Fashion That Speaks</h2>
                <p>Premium Quality Products</p>
                <a href="#" class="btn btn-danger">Explore</a>
            </div>
        </div>

        <div class="carousel-item active">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b" class="d-block w-100">
            <div class="carousel-caption">
                <h2 class="fw-bold">Shop Smart</h2>
                <p>Best Prices Guaranteed</p>
                <a href="#" class="btn btn-danger">Buy Now</a>
            </div>
        </div>
        
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f" class="d-block w-100">
            <div class="carousel-caption">
                <h2 class="fw-bold">New Season Arrivals</h2>
                <p>Up to 50% Off</p>
                <a href="#" class="btn btn-danger">Shop Now</a>
            </div>
        </div>

    </div>

    <button class="carousel-control-prev" data-bs-target="#mainSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" data-bs-target="#mainSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Products -->
<section class="py-5">
    <div class="container">
        <h3 class="text-center fw-bold mb-4">Trending Products</h3>

        <div class="row g-4">
			@foreach($products as $pr)
			
            <div class="col-md-3">
				<a href="{{ route('product_info',$pr->id) }}" style="text-decoration: none;">
                <div class="card product-card shadow-sm">
                    <img src="{{ asset('storage/'.$pr->image) }}">
                    <div class="card-body text-center">
                        <h6>{{ $pr->name }}</h6>
                        
                        
                        @if($pr->discount_price > 0 && $pr->discount_price != null  &&  $pr->discount_price !=  0.00)
                        <span class="old-price">₹{{ $pr->price }}</span>
                        <span class="new-price">₹{{ $pr->discount_price }}</span>
                        @else
                        <span>₹{{ $pr->price }}</span>
                        @endif
                        
                        
                        
						<div class="gap-2 align-items-center">
						</div>
                    </div>
                </div>
                
                </a>
            </div>
           
            @endforeach
                    
        
        </div>
    </div>
</section>

@include('home.footer')

