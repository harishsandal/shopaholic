<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Products;
use App\Models\Customer;
use App\Models\Orders;
use App\Models\OrderProducts;
use App\Models\States;
use App\Models\ProductAttribute;



use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index(){
		$products = Products::where('status', 1)
        ->orderBy('name')
        ->get();
		return view('home/home',['products' => $products ]);
	}
	//~ public function add(Request $request)
    //~ {
        //~ $cart = session()->get('cart', []);

        //~ $id = $request->id;

        //~ if(isset($cart[$id])) {
            //~ $cart[$id]['qty']++;
        //~ } else {
            //~ $cart[$id] = [
                //~ "id"  => $request->id,
                //~ "sku"  => $request->sku,
                //~ "name"  => $request->name,
                //~ "price" => $request->price,
                //~ "qty"   => 1,
                //~ "image" => $request->image
            //~ ];
        //~ }

        //~ session()->put('cart', $cart);
        //~ return redirect()
			//~ ->to('/cart')
			//~ ->with('success', 'Product added to cart successfully.');
    //~ }

    public function cart()
    {
        return view('home.cart');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart');

        if(isset($cart[$request->id])) {
            $cart[$request->id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return back();
    }

    public function remove($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back();
    }
    public function checkout()
    {
		$states = States::orderBy('name')->get();
		if (session()->has('customer_id')) {
			$customerId = session('customer_id');
			$customer = Customer::find($customerId);
        
		}else{
			$customer = [];
		}
		return view('home.checkout',['customer' => $customer,'states' => $states]);
		
    }
    public function save_order(Request $request)
    {
		//~ dump($request->all());
		//~ dd($request->session()->all());
		$data = $request->all();
		$session_data = $request->session()->all();
		if(isset($session_data['cart']) && !empty($session_data['cart'])){
			$customer_exist = Customer::where('name', $request->name)
				->orWhere('email', $request->email)
				->orWhere('mobile_number', $request->phone)
				->first();

			if ($customer_exist) {
				$customerId = $customer_exist->id;
			}else{
				$customer = Customer::create([
					'name'   => $request->name,
					'email'  => $request->email,
					'mobile_number' => $request->phone,
					'state' => $request->state,
					'city' => $request->city,
					'address' => $request->address
				]);
				$customerId = $customer->id;
             }
             
			 	
			$cart_data = $session_data['cart'];
			
			$total = 0;
			foreach($cart_data as $val){
				$total += $val['price'];
			}
			$Orders = Orders::create([
				'name'   => $request->name,
				'email'  => $request->email,
				'mobile_number' => $request->phone,
				'state' => $request->state,
				'city' => $request->city,
				'address' => $request->address,
				'total' => $total
			]);
			$order_id = $Orders->id;
			foreach($cart_data as $val){
				$OrderProducts = OrderProducts::create([
					'order_id'   => $order_id,
					'product_id'   => $order_id,
					'product_name'   => $val['name'],
					'product_image'   => $val['image'],
					'product_sku'   => $val['name'],
					'product_price'   => $val['price'],
				]);
			}
				
			
			session()->forget('cart');
			return view('home.success', [
				'orderId' => $order_id,
				 'total'   => $total
			]);
		}else{
			return back()->withErrors([
					'error' => 'Cart Should ot be Empty.'
			]);
    
		}
		
	}
	public function register_form(){
		$states = States::orderBy('name')->get();

		return view('home.register',['states' => $states]);
	}
	public function register_save(Request $request){
		
		$validated = $request->validate([
			  'name' => 'required|max:255',
			  'email' => 'required|unique:customer|max:255',
			  'mobile_number' => 'required|unique:customer|max:255',
			  'password'      => 'required|min:6',
		
		]);
		
		Customer::create([
			'name'          => $request->name,
			'email'         => $request->email,
			'mobile_number' => $request->mobile_number,
			'password'      => Hash::make($request->password),
			'state'         => $request->state,
			'city'          => $request->city,
			'address'       => $request->address,
			'status'       => 0,
		]);
		return back()->with('message' ,'Customer added successfully.');
	}
	public function login_form(){
		$states = States::orderBy('name')->get();

		return view('home.login',['states' => $states]);
	}
	public function login_save(Request $request)
	{
		$request->validate([
			'login'    => 'required',
			'password' => 'required',
		]);

		$customer = Customer::where('email', $request->login)
			->orWhere('mobile_number', $request->login)
			->first();

		if (!$customer || !Hash::check($request->password, $customer->password)) {
			return back()->with('login_error', 'Invalid login credentials');
		}

		// Store customer session
		session([
			'customer_id' => $customer->id,
			'customer_name' => $customer->name,
		]);

		return redirect('/')->with('message', 'Login successful');
	}
	public function get_menu(){
		$mainCategories = Category::whereNull('parent_id')->get();

		$allCategories = Category::whereNotNull('parent_id')->get();

		$result = [];

		foreach ($mainCategories as $main) {

			$children = $allCategories->filter(function ($cat) use ($main) {
				return in_array($main->id, $cat->parent_id);
			})->values();

			$result[] = [
				'id'       => $main->id,
				'name'     => $main->name,
				'children' => $children
			];
		}
		echo '<pre>';print_r($result);die;

		return $result;
		
	}
	public function main_menu_category(Request $request,$slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $breadCrumbs = [(object)['name' => $category->name,'url' => route('category_products',$slug)]];
        
        $query = Products::whereRaw(
			'FIND_IN_SET(?, category_id)',
			[$category->id]
		);

		
		if ($request->filled('min_price')) {
			$query->where('price', '>=', $request->min_price);
		}

		if ($request->filled('max_price')) {
			$query->where('price', '<=', $request->max_price);
		}

		
		if ($request->filled('discount')) {
			$query->whereNotNull('discount_price')
				  ->where('discount_price', '>', 0);
		}

		
		if ($request->sort === 'price_low') {
			$query->orderBy('price', 'asc');
		}

		if ($request->sort === 'price_high') {
			$query->orderBy('price', 'desc');
		}

		
		$products = $query->paginate(3);
        
        

        return view('home.products', compact('category', 'products','breadCrumbs'));
    }

    
   public function sub_menu_category(Request $request,$parent, $child)
   {
		
		$parentCategory = Category::where('slug', $parent)->firstOrFail();

		
		$childCategory = Category::where('slug', $child)
			->whereRaw('FIND_IN_SET(?, parent_id)', [$parentCategory->id])
			->firstOrFail();
		
		$breadCrumbs = [(object)['name' => $parentCategory->name,'url' => route('category_products',$parent)],(object)['name' => $childCategory->name,'url' => route('subcategory_products',[$parent,$child])]];
		
		$query = Products::whereRaw(
			'FIND_IN_SET(?, category_id)',
			[$parentCategory->id]
		)
		->whereRaw(
			'FIND_IN_SET(?, category_id)',
			[$childCategory->id]
		);

		
		if ($request->filled('min_price')) {
			$query->where('price', '>=', $request->min_price);
		}

		if ($request->filled('max_price')) {
			$query->where('price', '<=', $request->max_price);
		}

		
		if ($request->filled('discount')) {
			$query->whereNotNull('discount_price')
				  ->where('discount_price', '>', 0);
		}

		
		if ($request->sort === 'price_low') {
			$query->orderBy('price', 'asc');
		}

		if ($request->sort === 'price_high') {
			$query->orderBy('price', 'desc');
		}
		
		$products = $query->paginate(3);
		
		

		return view('home.products', compact(
			'parentCategory',
			'childCategory',
			'products',
			'breadCrumbs'
		));
	}
	public function shop(Request $request)
    {
        
        
        $breadCrumbs = [(object)['name' => 'Shop','url' => route('shop')]];
        
        $query = Products::query();

		
		if ($request->filled('min_price')) {
			$query->where('price', '>=', $request->min_price);
		}

		if ($request->filled('max_price')) {
			$query->where('price', '<=', $request->max_price);
		}

		
		if ($request->filled('discount')) {
			$query->whereNotNull('discount_price')->where('discount_price', '>', 0);
		}

		
		if ($request->sort === 'price_low') {
			$query->orderBy('price', 'asc');
		}

		if ($request->sort === 'price_high') {
			$query->orderBy('price', 'desc');
		}

		
		$products = $query->paginate(3);
        
        

        return view('home.products', compact('products','breadCrumbs'));
    }
	public function add_to_cart(Request $request)
	{
		$cart = session()->get('cart', []);
		$id = $request->id;
		$qty = (int) $request->quantity;

		if (isset($cart[$id])) {
			$cart[$id]['quantity'] += $qty;
		} else {
			$cart[$id] = [
				'id' => $request->id,
				'sku' => $request->sku,
				'name' => $request->name,
				'price' => $request->price,
				'image' => $request->image,
				'quantity' => $qty
			];
		}

		session()->put('cart', $cart);

		return response()->json([
			'success' => true,
			'count' => collect($cart)->sum('quantity')
		]);
	}
	public function logout(){
		session()->flush();
		session()->forget(['cart', 'coupon']); // Clear specific session keys

		return redirect('/')->with('success', 'Logged out successfully');
	}
	public function product_info( $id ){
		$product = Products::findOrFail($id);
		$ProductAttributes = ProductAttribute::where('product_id',$id)->get();
		
		$relatedProducts = [];
		
		$categoryIds = explode(',', $product->category_id);
		foreach($categoryIds as $catKey => $catVal){
			$isParentCategory = Category::where('id', $catVal)->where('parent_id', '!=', 0)->exists();
			
			if ($isParentCategory) {
				$relatedProducts = Products::whereRaw('FIND_IN_SET(?, category_id)',[$catVal])->where('id', '!=', $id)->get();
			}
		}
		//~ echo '<pre>';print_r($relatedProducts);die;
		return view('home.product',['product' => $product,'relatedProducts' => $relatedProducts,'ProductAttributes' => $ProductAttributes]);
	}



	
}
