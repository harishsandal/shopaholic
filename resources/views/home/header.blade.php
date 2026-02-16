<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopaholic</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .navbar-brand span {
            color: #ff4d6d;
        }
        .carousel-item {
            height: 420px;
        }
        .carousel-item img {
            height: 100%;
            object-fit: cover;
        }
        .carousel-caption {
            background: rgba(0,0,0,0.5);
            padding: 20px;
            border-radius: 12px;
        }
        
        .product-card {
            transition: transform .3s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        /* ===== Dropdown submenu ===== */
.navbar-nav .nav-item {
    position: relative;
}

.navbar-nav .submenu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 220px;
    background: #fff;
    padding: 8px 0;
    margin: 0;
    list-style: none;
    border-radius: 6px;
    box-shadow: 0 10px 25px rgba(0,0,0,.15);
    z-index: 9999;
}

.navbar-nav .submenu li a {
    display: block;
    padding: 8px 15px;
    color: #333;
    text-decoration: none;
    font-size: 14px;
}

.navbar-nav .submenu li a:hover {
    background: #f8f9fa;
    color: #ff4d6d;
}

/* show submenu on hover */
.navbar-nav .nav-item:hover > .submenu {
    display: block;
}


.old-price {
  text-decoration: line-through;
  color: #999;
  margin-right: 8px;
}

.new-price {
  color: #e53935;
  font-weight: bold;
  font-size: 18px;
}




    </style>
    
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            Shop<span>aholic</span>
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>
                
                @php
					$categories = categoryMenu();
				@endphp
				@foreach($categories as $cat)
					<li class="nav-item">
						<a href="{{ route('category_products', strtolower($cat['slug'])) }}" class="nav-link">{{ $cat['name'] }}</a>

						@if(count($cat['children']))
							<ul class="submenu">
								@foreach($cat['children'] as $child)
									<li>
										<a href="{{ route('subcategory_products', [$cat['slug'],$child->slug]) }}">{{ $child->name }}</a>
									</li>
								@endforeach
							</ul>
						@endif
					</li>
				@endforeach
				
				<li class="nav-item"><a class="nav-link" href="{{ url('/shop') }}">Shop</a></li>
               
                @if(session()->has('customer_id'))
				<!-- Logged-in menu -->
				<li class="nav-item">
					<span class="nav-link">
						Hi, {{ session('customer_name') }}
					</span>
				</li>

				<li class="nav-item">
					<a class="nav-link" href="{{ route('logout') }}">
						Logout
					</a>
				</li>
			@else
			<!-- Guest menu -->
			<li class="nav-item">
				<a class="nav-link" href="{{ route('customer_login') }}">
					Login
				</a>
			</li>

			<li class="nav-item">
				<a class="nav-link" href="{{ route('customer_register') }}">
					Register
				</a>
			</li>
		    @endif
		    
		    <li class="nav-item">
				<a href="{{ url('cart') }}" class="btn btn-outline-dark nav-link">
					Cart (<span id="cart-count">{{ count(session('cart', [])) }}</span>)
				</a>
	       </li>	    
		    
		    
            </ul>
        </div>
    </div>
</nav>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="cartToast" class="toast align-items-center text-bg-success border-0">
        <div class="d-flex">
            <div class="toast-body">
                Product added to cart
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
