<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\CartResource;
use App\Http\Resources\OrderResource;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;
use Nette\Utils\DateTime;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Session;
use Validator;  
use DB;

class GeneralController extends Controller
{
    public function index(){
        $user = Auth::user();
        if(isset($user)){
            $user = $this->getUserResource($user);
            if($user->type == 'ADMIN') {
                $dashboardData = $this->dashboardAdminData();
                return view('pages.admin-dashboard', compact(['user','dashboardData']))->with('_page','dashboard');
            } else {
                return redirect(route('my-orders'));
                return view('pages.dashboard', compact(['user']))->with('_page','dashboard');
            }
        } 
        $allProducts = $this->allProducts();
        $categories = Category::where('status', 'ACTIVE')->where('deleted_flag', 0)->get();
        $products = $this->formattedProducts($allProducts);
        return view('pages.home', compact(['categories', 'products']))->with('_page','home');
    }

    public function home(){
        $categories = Category::with('products')
        ->whereHas('products', function($q) {
            $q->where('status', 'ACTIVE');
            $q->where('deleted_flag', 0);
        })
        ->where('status', 'ACTIVE')->where('deleted_flag', 0)->get();
        $categories = $this->formatteCategories($categories);
        $user = Auth::user();
        if(isset($user)){
            $user = $this->getUserResource($user);
            return view('pages.home', compact(['user', 'categories']))->with('_page','home');
        } 
        return view('pages.home', compact(['categories']))->with('_page','home');
    }

    public function menu(){
        $allProducts = $this->allProducts();
        if(count($allProducts) == 0){
            return;
        } 
        $categories = Category::where('status', 'ACTIVE')->where('deleted_flag', 0)->get();
        $products = $this->formattedProducts($allProducts);
        $user = Auth::user();
        if(isset($user)){
            $user = $this->getUserResource($user);
            return view('pages.menu', compact(['user', 'categories', 'products']))->with('_page','menu');
        } 
        return view('pages.menu', compact(['categories', 'products']))->with('_page','menu');
    }

    public function users(){
        $user = Auth::user();
        $user = $this->getUserResource($user);
        return view('pages.users', compact(['user']))->with('_page','users');
    }

    public function categories(){
        $user = Auth::user();
        $user = $this->getUserResource($user);
        return view('pages.categories', compact(['user']))->with('_page','categories');
    }

    public function products(){
        $user = Auth::user();
        $user = $this->getUserResource($user);
        $categories = Category::where('status', 'ACTIVE')->where('deleted_flag', 0)->get();
        return view('pages.products', compact(['user', 'categories']))->with('_page','products');
    }

    public function cart(){
        $user = Auth::user();
        $user = $this->getUserResource($user);
        return view('pages.cart', compact(['user']))->with('_page','cart');
    }

    public function orders(){
        $user = Auth::user();
        $user = $this->getUserResource($user);
        return view('pages.orders', compact(['user']))->with('_page','orders');
    }

    public function myOrders(){
        $user = Auth::user();
        $user = $this->getUserResource($user);
        return view('pages.my-orders', compact(['user']))->with('_page','my orders');
    }

    public function checkout() {
        $user = Auth::user();
        if(isset($user)){
            $user = $this->getUserResource($user);
            if(session('CHECKOUT_SESSION_ID') != null){
                $checkoutSessionIds = session('CHECKOUT_SESSION_ID'); // CHECKOUT_SESSION_ID = [2,3,4,5] cart_ids
                if (is_array($checkoutSessionIds)) {
                    $cart_ids = session('CHECKOUT_SESSION_ID'); 
                    $carts = Cart::with('product.category')
                    ->whereHas('product', function($q) {
                        $q->where('status', 'ACTIVE');
                        $q->where('deleted_flag', 0);
                    })
                    ->whereHas('product.category', function($q) {
                        $q->where('status', 'ACTIVE');
                        $q->where('deleted_flag', 0);
                    })
                    ->whereIn('id', $checkoutSessionIds)->get();
                    $carts = $this->formattedCarts($carts);
                    return view('pages.checkout', compact(['carts', 'user']))->with('_page','checkout');
                }
                $product_id = session('CHECKOUT_SESSION_ID');
                $products = Product::where('id', $product_id)->get();
                $products = $this->formattedProducts($products);
                return view('pages.checkout', compact(['products', 'user']))->with('_page','checkout');
                
            } else if (session('CHECKOUT_SUCCESS') != null) {
                $success = true;
                return view('pages.checkout', compact(['user', 'success' ]))->with('_page','checkout');
            }
        }
        return view('pages.home')->with('_page','home');
    }

    private function allProducts($id="", $category_id="") {
        $products = Product::with('category')
            ->whereHas('category', function($q) {
                $q->where('status', 'ACTIVE');
            })
            ->where('status', 'ACTIVE')
            ->where('deleted_flag', 0);
        if($category_id!="") {
            $products->where('id', '!=', $id);
            $products->where('category_id', $category_id);
        }
        $products = $products->orderByDesc('created_at')->get();
    
        return $products;
    }

    private function formatteCategories(&$categories){
        foreach($categories as &$category) {
            $category->products = $this->formattedProducts($category->products);
        }
        return $categories;
    }

    private function formattedCarts(&$carts){
        foreach($carts as &$cart) {
            $cart->product = $this->formattedProduct($cart->product);
        }
        return $carts;
    }

    private function formattedOrderItems(&$items){
        foreach($items as &$item) {
            $item->product = $this->formattedProduct($item->product);
        }
        return $items;
    }

    private function formattedProduct($product){
        $product->uc_name = ucfirst($product->name);
        $product->image = $product->image ? URL::to('/assets/media/images/products/'.$product->image) : URL::to('/assets/media/no-image-available.jpeg');
        return $product;
    }

    private function formattedProducts(&$products){
        foreach($products as &$product) {
            $product->uc_name = ucfirst($product->name);
            $product->image = $product->image ? URL::to('/assets/media/images/products/'.$product->image) : URL::to('/assets/media/no-image-available.jpeg');
        }
        return $products;
    }

    private function formattedDate($date) {
        $dateTime = DateTime::from($date);
        return $dateTime->format('d M Y');
    }

    public function dataFunctions(Request $request, string $id) {
        $user = Auth::user();
        if ($request->ajax()) {
            if ($id === 'get-products') {
                $products = Product::with('category')->where('user_id', $user->id)->where('deleted_flag', 0)->orderByDesc('created_at')->get();
                $resources = ProductResource::collection($products);
                return response()->json(['data'=>$resources]);
            } else if ($id === 'get-product') {
                $data = Product::findOrFail($request->item_id);
                $data = new ProductResource($data);
                return response()->json(['data'=>$data]);
            }  else if ($id === 'get-categories') {
                $data = Category::where('deleted_flag', 0)->get();
                return response()->json(['data'=>$data]);
            } else if ($id === 'get-category') {
                $data =  Category::findOrFail($request->item_id);
                return response()->json(['data'=>$data]);
            } else if ($id === 'get-users') {
                $data = User::where('id', '!=', $user->id)->where('deleted_flag', 0)->orderByDesc('created_at')->get();
                $resources = UserResource::collection($data);
                return response()->json(['data'=>$resources]);
            } else if ($id === "get-cart-items") {
                $data = Cart::with('product.category')
                ->whereHas('product', function($q) {
                    $q->where('status', 'ACTIVE');
                    $q->where('deleted_flag', 0);
                })
                ->whereHas('product.category', function($q) {
                    $q->where('status', 'ACTIVE');
                    $q->where('deleted_flag', 0);
                })->where('user_id', $user->id)->orderByDesc('created_at')->get();
                $resources = CartResource::collection($data);
                return response()->json(['data'=>$resources]);
            } else if ($id === "get-my-orders") {
                $data = Order::with('order_items', 'user')->where('user_id', $user->id)->orderByDesc('created_at')->get();
                $resources = OrderResource::collection($data);
                return response()->json(['data'=>$resources]);
            } else if ($id === "get-orders") {
                $data = Order::with('order_items', 'user')->orderByDesc('created_at')->get();
                $resources = OrderResource::collection($data);
                return response()->json(['data'=>$resources]);
            } else if ($id === 'get-chart-data-revenue') {
                $revenueData = $this->revenueData();
                return response()->json(['data'=>$revenueData]);
            }
        }
    }

    public function crudFunctions(Request $request, string $id) {
        $user = Auth::user();
        if($request->ajax()) {
            if ($id === 'user-status') {
                $resource = User::findOrFail($request->id);
                $status['status'] = $resource->status == 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
                $resource->update($status);
                if ($resource->wasChanged()) {
                    return response([
                        'status' => 'success',
                        'message' => 'Successfuly change status',
                        'stat' => $status['status']
                    ]);
                } else {
                    return response([ 'status' => 'no_changes', 'message' => 'Nothing change!']);
                } 
            } else if ($id === "category-post") {
                if(isset($request->id)) {
                    $validatedData = $request->validate([
                        'name' => [
                            'required',
                            'string',
                            Rule::unique('categories', 'name')->where(function ($query) use ($request) {
                                return $query->where('deleted_flag', 0);
                            })->ignore($request->id), 
                        ],
                    ]);
                    $resource = Category::findOrFail($request->id);
                    $resource->update($validatedData);
                    if ($resource->wasChanged()) {
                        return response([
                            'status' => 'success',
                            'message' => 'Update successfully.',
                        ]);
                    } else {
                        return response([ 'status' => 'no_changes', 'message' => 'Nothing change!']);
                    } 
                }
                
                $validatedData = $request->validate([
                    'name' => [
                        'required',
                        'string',
                        Rule::unique('categories', 'name')->where(function ($query) {
                            return $query->where('deleted_flag', 0);
                        }), 
                    ],
                ]);
                $resource = new Category;
                $save = $resource->create($validatedData);
                if (!$save) {
                    return response('Failed to add, please try again.', 422);
                } 
                $newdata = [
                    'id' => $save->id,
                    'name' => $save->name,
                    'status' => 'ACTIVE'
                ];
                return response([
                    'status' => 'success',
                    'message' => 'Successfully added.',
                    'data' => $newdata
                ]);
            } else if ($id === "category-delete") {
                $resource = Category::findOrFail($request->id);
                $resource->deleted_flag = 1;
                $deleted = $resource->update();
                if (!$deleted) {
                    return response('Failed to delete, please try again.', 422);
                } 
                return response([
                    'status' => 'success',
                    'message' => 'Successfully deleted.',
                    'id' => $request->id
                ]);
            } else if ($id === "category-status") {
                $resource = Category::findOrFail($request->id);
                $status['status'] = $resource->status == 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
                $resource->update($status);
                if ($resource->wasChanged()) {
                    return response([
                        'status' => 'success',
                        'message' => 'Status changed to '.ucfirst($status['status']),
                        'stat' => $status['status']
                    ]);
                } else {
                    return response([ 'status' => 'no_changes', 'message' => 'Nothing change!']);
                } 
            } else if ($id === "product-post") {
                if($request->id){
                    $vdata = $request->validate([
                        'name' => [
                            'required',
                            'string',
                            Rule::unique('products', 'name')->where(function ($query) {
                                return $query->where('deleted_flag', 0);
                            })->ignore($request->id), // Adjust 'id' as needed for update scenarios
                        ],
                        'category' => 'exists:categories,id',
                        'description' => 'nullable|string',
                        'price' => 'required|numeric',
                        'stock' => 'required|numeric',
                        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    ]);

                    $tosave['name'] = $vdata['name'];
                    $tosave['category_id'] = $vdata['category'];
                    $tosave['price'] = $vdata['price'];
                    $tosave['stock'] = $vdata['stock'];
                    $tosave['description'] = $vdata['description'];
                    
                    $resource = Product::findOrFail($request->id);
                    if(isset($vdata['image'])) {
                        $relativePath = $this->saveImage($request->file('image'),'products');
                        if(isset($relativePath)){
                            $tosave['image'] = $relativePath;
                            if (!empty($resource->image)) {
                                $absolutePath = 'assets/media/images/products';
                                $this->deleteImage($resource->image,$absolutePath);
                            }
                        }
                    }

                    $resource->update($tosave);
                    if ($resource->wasChanged()) {
                        return response([
                            'status' => 'success',
                            'message' => 'Update successfully.',
                        ]);
                    } else {
                        return response([ 'status' => 'no_changes', 'message' => 'Nothing change!']);
                    }

                }

                $vdata = $request->validate([
                    'name' => [
                        'required',
                        'string',
                        Rule::unique('products', 'name')->where(function ($query) {
                            return $query->where('deleted_flag', 0);
                        }), // Adjust 'id' as needed for update scenarios
                    ],
                    'category' => 'exists:categories,id',
                    'description' => 'nullable|string',
                    'price' => 'required|numeric',
                    'stock' => 'required|numeric',
                    'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
                ]);

                $tosave['name'] = $vdata['name'];
                $tosave['category_id'] = $vdata['category'];
                $tosave['price'] = $vdata['price'];
                $tosave['stock'] = $vdata['stock'];
                $tosave['description'] = $vdata['description'];
                $tosave['user_id'] = $user->id;
                
                if(isset($vdata['image'])) {
                    $relativePath = $this->saveImage($request->file('image'),'products');
                    if(isset($relativePath)){
                        $tosave['image'] = $relativePath;
                    }
                }

                $resource = new Product;
                $save = $resource->create($tosave);
                if (!$save) {
                    return response('Failed to add, please try again.', 422);
                } 

                $product = Product::with('category')->where('id', $save->id)->first();
                $newdata = new ProductResource($product);
                return response([
                    'status' => 'success',
                    'message' => 'Successfully added.',
                    'data' => $newdata
                ]);
            } else if ($id === "product-delete") {
                $resource = Product::findOrFail($request->id);
                $resource->deleted_flag = 1;
                $deleted = $resource->update();
                if (!$deleted) {
                    return response('Failed to delete, please try again.', 422);
                } 
                return response([
                    'status' => 'success',
                    'message' => 'Successfully deleted.',
                    'id' => $request->id
                ]);
            } else if ($id === "product-status") {
                $resource = Product::findOrFail($request->id);
                $status['status'] = $resource->status == 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
                $resource->update($status);
                if ($resource->wasChanged()) {
                    return response([
                        'status' => 'success',
                        'message' => 'Status changed to '.ucfirst($status['status']),
                        'stat' => $status['status']
                    ]);
                } else {
                    return response([ 'status' => 'no_changes', 'message' => 'Nothing change!']);
                } 
            } else if ($id === 'order-add') {
                // Validate the request data
                $vdata = $request->validate([
                    'receiver_name' => 'required|string',
                    'phone_number' => 'required|string',
                    'address' => 'required|string',
                    'type' => 'required|string',
                    'ids' => 'required|array',
                    'cart_ids' => 'nullable|array',
                    'quantity' => 'required|array'
                ]);
            
                // Initialize totals
                $sub_total = 0;
                $grand_total = 0;
            
                // Calculate the sub_total and grand_total
                foreach($vdata['ids'] as $key => $product_id) {
                    $product = Product::findOrFail($product_id);
                    $subtotal = $product->price * $vdata['quantity'][$key];
                    $sub_total += $subtotal;
                    $grand_total += $subtotal;
                }
            
                // Create new Order
                $order = new Order;
                $order->user_id = $user->id;
                $order->sub_total = $sub_total; // Use $sub_total instead of $subtotal
                $order->grand_total = $grand_total; // Use $grand_total instead of $subtotal
                $order->type = $vdata['type'];
                $order->receiver_name = $vdata['receiver_name'];
                $order->phone_number = $vdata['phone_number'];
                $order->address = $vdata['address'];
            
                // Save the order and check for success
                if ($order->save()) {
                    // Save each order item
                    foreach($vdata['ids'] as $key => $product_id) {
                        $product = Product::findOrFail($product_id);
                        $total = $product->price * $vdata['quantity'][$key];
            
                        $orderItem = new OrderItem;
                        $orderItem->order_id = $order->id;
                        $orderItem->user_id = $user->id;
                        $orderItem->product_id = $product_id;
                        $orderItem->total_price = $total;
                        $orderItem->price = $product->price;
                        $orderItem->quantity = $vdata['quantity'][$key];
            
                        if ($orderItem->save()) {
                            // Subtract the quantity from product stock
                            $product->stock -= $vdata['quantity'][$key];
                            if($product->stock >= 0) {
                                $product->save();
                            } else {
                                $order->delete(); 
                                return response([
                                    'status' => 'error',
                                    'message' => 'Something went wrong in product stocks. Please try again.'
                                ], 422);
                            }

                            if(isset($request->cart_ids) && count($vdata['cart_ids']) > 0) {
                                $cart = Cart::where('id', $vdata['cart_ids'][$key])->first();
                                $cart->quantity -= $vdata['quantity'][$key];
                                if($cart->quantity > 0) {
                                    $cart->save();
                                } else {
                                    $cart->delete();
                                }
                            }
                        } else {
                            return response([
                                'status' => 'error',
                                'message' => 'Failed to save order item.'
                            ]);
                        }
                    }
            
                    // Set session variables and return success response
                    Session::put('CHECKOUT_SUCCESS', true);
                    session()->forget('CHECKOUT_SESSION_ID');
            
                    return response([
                        'status' => 'success',
                        'message' => 'Request sent.'
                    ]);
                } else {
                    return response([
                        'status' => 'error',
                        'message' => 'Failed to save order.'
                    ]);
                }
            } else if ($id === 'order-update') {
                $vdata = $request->validate([
                    'id' => 'exists:orders,id',
                    'status' => 'required|string',
                ]);
                $order = Order::findOrFail($vdata['id']);
                $order->status = $vdata['status'];
                if($order->save()) {
                    $status = strtolower($vdata['status']);
                    return response([
                        'status' => 'success',
                        'message' => 'Order '.$status,
                    ]);
                }
                return response()->json(['status' => 'Error. Please try  again'], 500);
            } else if ($id === "cart-add") {
                $vdata = $request->validate([
                    'product_id' => 'exists:products,id',
                ]);
                $exist = Cart::where('product_id',$vdata['product_id'])->where('user_id', $user->id)->first();
                if($exist){
                    $product = Product::findOrFail($vdata['product_id']);
                    if($exist->quantity == $product->stock){
                        return response([
                            'status' => 'failed',
                            'message' => 'You have reached the quantity limit!',
                        ]);
                    }
                    $exist->quantity += 1;
                    if($exist->save()){
                        return response([
                            'status' => 'success',
                            'message' => 'Successfully added.',
                        ]);
                    }
                    return response('Failed to add, please try again.', 422);
                }

                $vdata['user_id'] = $user->id;
                $resource = new Cart;
                $save = $resource->create($vdata);
                if (!$save) {
                    return response('Failed to add, please try again.', 422);
                } 
                return response([
                    'status' => 'success',
                    'message' => 'Successfully added.',
                ]);
            } else if ($id === "cart-delete") {
                $resource = Cart::findOrFail($request->id);
                $deleted = $resource->delete();
                if (!$deleted) {
                    return response('Failed to delete, please try again.', 422);
                } 
                return response([
                    'status' => 'success',
                    'message' => 'Successfully delete.',
                    'id' => $request->id
                ]);
            } 
            
        }
    }
    
    public function homeFunctions(Request $request, string $id){
        $user = Auth::user();
        if($request->ajax()){
            if ($id === 'checkout-session') {
                if(isset($request->cart_ids) && count($request->cart_ids) > 0){
                    Session::put('CHECKOUT_SESSION_ID', $request->cart_ids);
                    return response('success',200);
                } 
                $product = Product::findOrFail($request->product_id);
                if(!$product) {
                    return response('Something went wrong.',500);
                }
                Session::put('CHECKOUT_SESSION_ID', $request->product_id);
                return response('success',200);
            }
        }
    }

    public function htmlFunctions(Request $request, string $id) {
        $data = $request->all();
        $user = Auth::user();
        if ($request->ajax()) {
            if ($id === 'get-alert') {
                $data = $request->alert_data;
                $type = $request->alert_type;
                return view('components.alert', compact('data','type'))->render();
            } else if ($id === 'get-order-modal-form') {
                $order = Order::with('order_items', 'user')->where('id', $request->id)->first();
                $order->order_items = $this->formattedOrderItems($order->order_items);
                $data = $order;
                $hasAction = true;
                $isAdmin = $user->type == 'USER' ? false : true;
                $grand_total = 0;
                return view('components.order-modal-form', compact('data', 'hasAction', 'isAdmin', 'grand_total'))->render();
            }
        }
    }

    private function getUserResource($user){
        $user['image']  = $user->image ? URL::to('images/avatars/'. $user->image) : URL::to('http://ssl.gstatic.com/accounts/ui/avatar_2x.png');
        return $user;
    }

    private function dashboardAdminData(){
        $user = Auth::user();
        $dashboardData = new \stdClass(); 
        $dashboardData->active_products = Product::with('category')->where('status','ACTIVE')->where('deleted_flag', 0)->count();
        $dashboardData->active_users = User::where('status','ACTIVE')->where('deleted_flag', 0)->count();
        $dashboardData->active_categories = Category::where('status','ACTIVE')->where('deleted_flag', 0)->count();
        $dashboardData->orders = Order::count();
        return  $dashboardData;
    }

    private function revenueData()
    {
        $user = Auth::user();
        $start_date = Carbon::now()->subDays(30); // Assuming you want to get revenue for the last 30 days
        $end_date = Carbon::now();

        $daily_revenue = Order::
            whereNotIn('status', ['PENDING', 'CANCELLED'])
            ->whereBetween('created_at', [$start_date, $end_date])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('created_at')
            ->selectRaw('DATE(created_at) as date, SUM(grand_total) as total')
            ->get();

        // Prepare data for the line chart
        $dates = [];
        $revenues = [];

        foreach ($daily_revenue as $day) {
            $dates[] = $day->date;
            $revenues[] = $day->total;
        }
        return ['dates' => $dates, 'revenues' => $revenues];
    }

    private function saveImage($image, $folderpath, $fileType='') {
        $folder = '';
        $filename = '';
        if ($fileType === 'favicon') {
            $folder = '/';
            $filename = 'favicon';
        } else if ($fileType === 'logo') {
            $folder = 'assets/media/'.$folderpath;
            $filename = 'catering'.'_'.uniqid();
        } else {
            $folder = 'assets/media/images/'.$folderpath;
             // Generate a random filename
            $filename = uniqid() . '_' . time();
        }
        // Create folder if it doesn't exist
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0777, true); // Recursively create directory
        }
        // You can adjust this according to your needs
        $extension = $image->getClientOriginalExtension();
        $filenameWithExtension = $filename . '.' . $extension;
        // Save the file
        $file = $image;
        $file-> move(public_path($folder), $filenameWithExtension);
        // return filname
        return $filenameWithExtension;
    }

    private function deleteImage($image, $folderpath){
        // Construct the full path
        $filePath = public_path($folderpath . '/' . $image);
        // Check if the file exists before attempting to delete it
        if (file_exists($filePath)) {
            // Delete the file
            unlink($filePath);
            return true;
        }
        return false;
    }
}
