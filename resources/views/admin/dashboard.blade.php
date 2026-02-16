@include('admin.header')
<div class="container-fluid">
  <div class="row">
    @include('admin.sidebar')
    <div class="col-md-10 p-4">
      <h3>Dashboard</h3>

      <div class="row mb-4">
        <div class="col-md-3">
          <div class="card text-center">
			<a href="{{ url('admin/orders') }}">
            <div class="card-body">
              <h6>Total Orders</h6>
              <h4>{{ $order_count }}</h4>
            </div>
            
            </a>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center">
            <a href="{{ url('admin/product') }}">
            <div class="card-body">
              <h6>Products</h6>
              <h4>{{ $product_count }}</h4>
            </div>
          
            </a>
          </div>
        </div>
      
        <div class="col-md-3">
          <div class="card text-center">
			<a href="{{ url('admin/customer') }}">
            <div class="card-body">
              <h6>Customers</h6>
              <h4>{{ $customer_count }}</h4>
            </div>
            </a>
          </div>
        </div>
      
      
      </div>

    </div>
  </div>
</div>
@include('admin.footer')
