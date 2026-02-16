<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Products;
use App\Models\Customer;
use App\Models\States;
use App\Models\Orders;
use App\Models\ProductAttribute;


use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(){//harry controller
		$products = Products::all();
		$orders = Orders::all();
		$customers = Customer::all();
		
		$product_count = count($products);
		$order_count = count($orders);
		$customer_count = count($customers);
		return view('admin/dashboard', compact('product_count','order_count','customer_count'));
	}
	public function product(){
		$products = Products::all();
		return view('admin/product_list',['products' => $products ]);
	}
    public function add_product_form(){
		$categories = Category::where('status', 1)
        ->orderBy('name')
        ->get();
		return view('admin/add_product',['categories' => $categories ]);
	}
	public function add_product_save(request $request){
		$validated = $request->validate([
			'name' => 'required|unique:products|max:255',
			'sku' => 'required|unique:products|max:255',
			'price' => 'required|max:255',
			'category_id' => 'required',
			'image' => 'required',
		]);
		//~ dump($request->all());
		$data = $request->all();
		$data['slug'] = $request->slug ?? Str::slug($request->name);

		if ($request->hasFile('image')) {
			$data['image'] = $request->file('image')
									 ->store('products', 'public');
		}

		$product = Products::create($data);

        $productId = $product->id;

		if($request->attr_name){
			foreach($request->attr_name as $key => $val){
				$attributeData['product_id'] = $productId;
				$attributeData['attribute_name'] = $val;
				if(!empty($attributeData['attribute_name'])){
					$attributeData['attribute_value'] = $request->attr_value[$key];
					ProductAttribute::create($attributeData);
				}
			}
		}

		
		return redirect()->action([AdminController::class, 'product'])->with('success', 'Product saved');

	}
	
	
	
	
	public function category(){
		$categories = Category::where('status', 1)
        ->orderBy('name')
        ->get();
		return view('admin/category_list',['categories' => $categories ]);
	}
    public function category_form(){
		$categories = Category::where('status', 1)
        ->orderBy('name')
        ->get();
        //~ echo '<pre>';print_r($categories);die;
		return view('admin/add_category',['categories' => $categories ]);
	}
    public function category_save(request $request){
		$validated = $request->validate([
			//'name' => 'required|unique:categories|max:255',
			'name' => 'required|unique:categories|max:25',
			'slug' => 'required|unique:categories|max:255'
		]);
		$data = $request->all();
		$data['slug'] = $request->slug ?? Str::slug($request->name);

		if ($request->hasFile('image')) {
			$data['image'] = $request->file('image')
									 ->store('categories', 'public');
		}
		if (isset($data['parent_id']) && is_array($data['parent_id'])) {
			$data['parent_id'] = implode(',', $data['parent_id']);
		}

		Category::create($data);

		return redirect()->back()->with('success','Category saved');
		//~ dump($request->all());die;
	}
	public function category_delete($id)
	{
		$category = Category::find($id);
    
		if (!$category) {
			return redirect()->to('/admin/category')->with('error', 'Category not found');
		}

		$category->delete(); // or ->forceDelete() if using soft deletes

		return redirect()
			->to('/admin/category')
			->with('success', 'Category deleted successfully');
	}
	public function category_edit($id)
	{
		$category = Category::findOrFail($id);
		$categories = Category::where('id', '!=', $id)->get(); 
		return view('admin/update_category',['category' => $category ,'categories' => $categories]);
	}
	public function category_update_save(request $request, $id)
	{
		$category = Category::findOrFail($id);

		$request->validate([
			'name' => 'required|max:25|unique:categories,name,' . $category->id,
			'slug' => 'required|max:255|unique:categories,slug,' . $category->id,
		]);

		$data = $request->all();
		$data['slug'] = $request->slug ?? Str::slug($request->name);

		if ($request->hasFile('image')) {
			if ($category->image && Storage::disk('public')->exists($category->image)) {
				Storage::disk('public')->delete($category->image);
			}

			$data['image'] = $request->file('image')
									 ->store('categories', 'public');
		}
		//~ echo '<pre>';print_r($data);die;

		$category->update($data);

		//~ return redirect()->back()->with('success','Category saved');
		return redirect()
			->to('/admin/category')
			->with('success', 'Category Updated successfully');
	}
	public function product_edit_form($id)
	{
		$product = Products::findOrFail($id);
        $categories = Category::all();
        $ProductAttributes = ProductAttribute::where('product_id',$id)->get();

        return view('admin.update_product', compact('product', 'categories','ProductAttributes'));
				 
	}
	public function product_update(Request $request, $id)
	{
		$product = Products::findOrFail($id);

		$request->validate([
			'name' => 'required',
			'price' => 'required',
			'image' => 'nullable|image'
		]);
		
		$data = $request->all();
		

		if ($request->hasFile('image')) {
			$data['image'] = $request->file('image')->store('products');
		}
		if (isset($data['category_id']) && is_array($data['category_id'])) {
			$data['category_id'] = implode(',', $data['category_id']);
		}

		$product->update($data);
		
		
		if($request->attr_name){
			
			ProductAttribute::where('product_id', $id)->delete();
			
			
			foreach($request->attr_name as $key => $val){
				$attributeData['product_id'] = $id;
				$attributeData['attribute_name'] = $val;
				if(!empty($attributeData['attribute_name'])){
					$attributeData['attribute_value'] = $request->attr_value[$key];
					ProductAttribute::create($attributeData);
				}
			}
		}
		
		
		
		return redirect()
			->to('/admin/product')
			->with('success', 'Product Updated successfully');				 
	}
	public function addCustomer()
    {
        $states = States::all();
        return view('admin.add_customer', compact('states'));
    }

    // SAVE new customer
    public function storeCustomer(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'mobile_number' => 'required',
            'password' => 'required|min:6',
        ]);

        Customer::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'mobile_number' => $request->mobile_number,
            'city'          => $request->city,
            'state'         => $request->state,
            'address'       => $request->address,
            'status'        => $request->status,
            'password'      => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Customer added successfully');
    }

    // Show EDIT form
    public function editCustomer($id)
    {
        $customer   = Customer::findOrFail($id);
        $states = States::all();

        return view('admin.update_customer', compact('customer', 'states'));
    }

    // UPDATE customer
    public function updateCustomer(Request $request, $id)
    {
        
       
        $user = Customer::findOrFail($id);
        //~ echo '<pre>';
        //~ print_r($request->all());
        //~ echo '<pre>';
        //~ print_r($user);
        
        
        //~ die;

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:customer,email,' . $user->id,
            'mobile_number' => 'required',
        ]);

        $user->update([
            'name'          => $request->name,
            'email'         => $request->email,
            'mobile_number' => $request->mobile_number,
            'city'          => $request->city,
            'state'         => $request->state,
            'address'       => $request->address,
            'status'        => $request->status,
        ]);

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
            $user->save();
        }

        //~ return redirect()->back()->with('success', 'Customer updated successfully');
        return redirect()->to('/admin/customer')->with('success', 'Customer Updated successfully');	
    }
    public function customer(){
		$customers = Customer::all();

        return view('admin.customer_list', compact('customers'));
	}
	public function orders(){
		$orders = Orders::all();

        return view('admin.order_list', compact('orders'));
	}
}
