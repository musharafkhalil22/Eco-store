<?php

namespace App\Http\Controllers;

use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Product;
use App\Models\Catagory;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Comment;
use App\Models\BuyProduct;
use App\Models\Blog;

use App\Models\Reply;
use Illuminate\Database\Eloquent\Collection;

class HomeController extends Controller
{
    public function redirect()
    {
        $usertype=Auth::user()->usertype;

        if($usertype=='0'){

            $total_product=product::all()->count();
            $total_user_order=order::all()->count();
            $total_guest_order=BuyProduct::all()->count();
            $total_user=user::all()->count();
            
            $Userorder=order::all();
            
            $Guestorder=BuyProduct::all();

            $total_revenue=0;

            foreach($Userorder as $order){

                $total_revenue = $total_revenue + $order->price;

            }

            foreach($Guestorder as $order){

                $total_revenue = $total_revenue + $order->price;

            }

            $delivery_status=order::where('delivery_status','=','Delivered')->get()->count();

            $delivery_processing=order::where('delivery_status','=','Processing')->get()->count();


            return view('admin.home',compact('total_product','total_user_order', 'total_guest_order' , 'total_user', 'total_revenue', 'delivery_status', 'delivery_processing'));
        }

        else
        {
            $products = Product::paginate(6);

            $comment = Comment::all();
            $reply = reply::all();
            
            $userId = Auth::id(); // Get the currently logged-in user
            $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
            $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders
        
            return view('home.userpage', compact('products', 'comment', 'reply', 'cartQuantity', 'orderCount'));
        }
    }

    public function index($id = null)
    {
    
    $products = Product::paginate(6);
    $comment = Comment::all();
    $reply = reply::all();
    
    $order = order::all();
    
    $buy = null;
    if ($id !== null) {
        $buy = BuyProduct::find($id);
    }
    
    
    $userId = Auth::id(); // Get the currently logged-in user
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders

    return view('home.userpage', compact('products','comment','reply',   'order', 'buy', 'cartQuantity', 'orderCount'));
    }

    public function product_details($slug){
        $product = Product::where('slug', $slug)->first();
       
        $userId = Auth::id(); // Get the currently logged-in user
        $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
        $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders

        return view('home.product_details', compact('product',  'orderCount', 'cartQuantity'));
    }

    public function add_cart(Request $request, $id)
{
    if (Auth::id()) {

        $user=Auth::user();

        $userid=$user->id;

        $product=product::find($id);

        $product_exit_id=cart::where('product_id', '=', $id)->where('user_id', '=', $userid)->get('id')->first();

        if($product_exit_id){
            $cart=cart::find($product_exit_id)->first();
            $quantity=$cart->quantity;
            $cart->quantity=$quantity + $request->quantity;

            if($cart->price = $product->discount_price != null){

                $cart->price = $product->discount_price * $cart->quantity;
    
            }
            else{
    
                $cart->price = $product->Price * $cart->quantity;
    
            }

            $cart->save();

            session()->flash('message', 'Product added to cart successfully!');

            return redirect()->back();
        }

        else 
        {

        $cart=new cart;

        $cart->name = $user->name;
        $cart->email = $user->email;
        $cart->phone = $user->phone;
        $cart->adress = $user->adress;
        $cart->user_id = $user->id;

        $cart->product_title = $product->title;

        if($cart->price = $product->discount_price != null){

            $cart->price = $product->discount_price * $request->quantity;

        }
        else{

            $cart->price = $product->Price * $request->quantity;

        }

        $cart->image = $product->image;
        $cart->product_id = $product->id;
        $cart->quantity = $request->quantity;

        $cart->save();

        session()->flash('message', 'Product added to cart successfully!');
        
        return redirect()->back();

    }
        
    } 
    
    else {
        return redirect('login')->with('error', 'Please login to add items to your cart.');
    }
}

public function show_cart(){
    if(Auth::check()){
        $id=Auth::user()->id;
    $cart=cart::where('user_id','=', $id )->get();

    $userId = Auth::id(); // Get the currently logged-in user
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders

    return view('home.show_cart', compact('cart', 'orderCount', 'cartQuantity'));
    }
    else{
        return redirect('login');
    }
}

public function remove_cart($id){
    $cart=cart::find($id);

    $cart-> delete();

    return redirect()->back();
}

public function cash_order(){

    $user=Auth::User();
    $userid=$user->id;

    $data=cart::where('user_id','=', $userid)->get();
    
    foreach($data as $data){

        $order=new order;

        $order->name=$data->name;
        $order->email=$data->email;
        $order->phone=$data->phone;
        $order->address=$data->adress;
        $order->user_id=$data->user_id;
        $order->Product_title=$data->product_title;
        $order->price=$data->price;
        $order->quantity=$data->quantity;
        $order->image=$data->image;
        $order->product_id=$data->product_id;

        $order->payment_status='Cash on Delivery';

        $order->delivery_status='Processing';

        Alert::info('We Have Received Your Order', 'We will Connect With You Soon');
        $order->save();

        $cart_id=$data->id;

        $cart=cart::find($cart_id);

        $cart->delete();

    }

    return redirect()->back();
}

public function show_order(){

    if(Auth::check()){

        $user=Auth::user();
        $userid=$user->id;
        $order = Order::where('user_id', $userid)->get();
        

        $userId = Auth::id(); // Get the currently logged-in user
        $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
        $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders

        return view('home.order', compact('order', 'orderCount', 'cartQuantity'));
    }
    else{
        return redirect('login');
    }
    
}

public function cancel_order($id){

    $order=order::find($id);

    $order->delivery_status='Order Canceled';

    $order->save();

    return redirect()->back()->with('message', 'Order canceled successfully.');
}

public function product_search(Request $request){

    $search_text=$request->search;

    $products=product::where('title', 'LIKE', "%$search_text%")->orWhere('catagory', 'LIKE', "%$search_text%")->paginate('6');

    $comment = Comment::all();
    $reply = reply::all();
    

    $userId = Auth::id(); // Get the currently logged-in user
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders

    return view('home.userpage', compact('products','comment', 'reply', 'cartQuantity', 'orderCount'));
}

public function add_comment(Request $request)
{
    // Validate the incoming request
    $request->validate([
        'comment' => 'required|string|max:500',
    ]);

    if (Auth::check()) {
        $comment = new Comment();

        $comment->name = Auth::user()->name; // Retrieve the authenticated user's name
        $comment->user_id = Auth::user()->id; // Retrieve the authenticated user's ID
        $comment->comment = $request->comment; // Ensure 'comment' field matches the request input

        $comment->save();

        return redirect()->back()->with('success', 'Comment added successfully.');
    } else {
        return redirect('login')->with('error', 'You must be logged in to add a comment.');
    }
}

public function add_reply(Request $request){
    if(Auth::check()){

        $reply=new reply;
        $comment=new comment;
        
        $reply->name = Auth::User()->name;
        $reply->user_id = Auth::User()->id;
        $reply->comment_id = $request->commentId;
        $reply->reply = $request->reply;

        $reply->save();

        return redirect()->back();
    }
    else {
        return redirect('login');
    }
}

public function products(){

    $products = Product::paginate(6);

    $comment = Comment::all();
    $reply = reply::all();
   

    $userId = Auth::id(); // Get the currently logged-in user
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders

    return view('home.all_product',compact('products', 'comment', 'reply', 'cartQuantity','orderCount'));
}

public function search_product(Request $request){

    $search_text=$request->search;

    $products=product::where('title', 'LIKE', "%$search_text%")->orWhere('catagory', 'LIKE', "%$search_text%")->paginate('6');

    $comment = Comment::all();
    $reply = reply::all();
   

    $userId = Auth::id(); // Get the currently logged-in user
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count(); // Active orders

    return view('home.all_product', compact('products','comment', 'reply', 'cartQuantity', 'orderCount'));
}

public function blog(){
    $userId = Auth::id();
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count();
    $blogs = Blog::latest()->paginate(12);
    return view('home.blog', compact( 'blogs', 'cartQuantity', 'orderCount'));
}

Public function privacy(){
    $userId = Auth::id();
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count();
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    return view('home.privacy', compact('cartQuantity', 'orderCount'));
}

public function about(){
    $userId = Auth::id();
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count();
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    return view('home.about', compact('cartQuantity', 'orderCount'));
}
public function terms(){
    $userId = Auth::id();
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count();
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    return view('home.terms', compact('cartQuantity', 'orderCount'));
}

public function contact(){
    $userId = Auth::id();
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count();
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    return view('home.contact', compact('cartQuantity', 'orderCount'));
}

public function detail($slug){
    $userId = Auth::id();
    $orderCount = Order::where('user_id', $userId)->whereIn('delivery_status', ['Processing'])->count();
    $cartQuantity = Cart::where('user_id', $userId)->sum('quantity');
    $blog = Blog::where('slug', $slug)->first();
    return view('home.blogdetail', compact('cartQuantity', 'blog', 'orderCount'));
}

}

