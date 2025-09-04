<?php

namespace App\Http\Controllers;

use illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use App\Models\Catagory;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use PDF;



class AdminController extends Controller
{
    public function view_catagory(){
        
        if(Auth::check() && (Auth::User()->usertype == 0)){

        $datas=catagory::all();

        return view('admin.catagory', compact('datas'));
     }
     else{

        return redirect('login');
        
     }
    }

    public function add_catagory(request $request){
        $data = new catagory;
        $data-> catagory_name = $request-> catagory;

        $data-> save();

        return redirect()-> back()-> with ('message', 'Catagory Added Succesfully');
    }

    public function delete_catagory($id) {
        $data=catagory::find($id);
        $data->delete();

        return redirect()-> back()-> with ('message', 'Catagory deleted Succesfully');
    }

    public function view_product(){
        if(Auth::check() && (Auth::User()->usertype == 0)){

        $catagory= catagory::all();

        return view('admin.product', compact('catagory'));

        }
        else {

            return redirect('login');
        
        }
    }

    public function add_product(request $request){
        $product= new product;
        
       
        $slug = $request-> slug ?? Str::slug($request->title);
        
        $image = $request-> image;
        $imagename = time(). '.'. $image-> getClientOriginalExtension();
        $request-> image-> move('product', $imagename);
        $product-> image = $imagename;
       

        product::create(
            ['title' => $request-> title,
            'slug' => $slug,
            'description' => $request-> description,
            'image' => $request-> imagename,
            'description' => $request-> description,
            'catagory' => $request-> catagory,
            'Price' => $request-> price,
            'discount_price' => $request-> discount_price,
            'quantity' => $request-> quantity,
            ]
        );

        return redirect()-> back()-> with ('message', 'Product Added Succesfully');
    }

    public function show_product(){

        if(Auth::check() && (Auth::User()->usertype == 0)){

            $product = product::all();
        return view('admin.show_product', compact('product'));

        }

        else {
            return redirect('login');
        }
        
    }

    public function delete_product($id){
        $product = product::find($id);
        $product->delete();
        return redirect()-> back()-> with ('message', 'Product Deleted Succesfully');
    }

    public function update_product($id){
        $product = product::find($id);
        $catagory= catagory::all();

        return view('admin.update_product', compact('product','catagory'));
    }

    public function order(){

        if(Auth::check() && (Auth::User()->usertype == 0)){

            $order = order::paginate(10);
        return view('admin.order', compact('order'));
        }
        else {
            return redirect('login');
        }
        
    }

    public function delivered($id){

        $order=order::find($id);
    
        $order->delivery_status=('Delivered');

        $order->payment_status=('Paid');

        $order->save();

        return redirect()->back();

    }

    public function print_pdf($id){

        $order=order::find($id);
        
        $pdf=PDF::loadview('admin.pdf', compact('order'));

        return $pdf->download('order_details.pdf');
    }

    public function search_data(Request $request){
        $searchText=$request->search;

        $order=order::where('name','LIKE',"%$searchText%")->orwhere('product_title','LIKE',"%$searchText%")->orwhere('phone','LIKE',"%$searchText%")->get();

        return view('admin.order', compact('order'));
    }

    public function update_product_confirm(Request $request, $id){
        $product=product::find($id);

    $product->title=$request->title;
    $product-> slug = $request-> slug ?? Str::slug($request->title);
    $product->description=$request->description;
    $product->Price=$request->price;
    $product->discount_price=$request->dis_price;
    $product->quantity=$request->quantity;
    $product->catagory=$request->catagory;

    $image = $request-> image;
    if($image){
        $imagename = time(). '.'. $image-> getClientOriginalExtension();

    $request->image->move('product', $imagename);
 
    $product->image=$imagename;
    }
    
    $product->save();

    return redirect()->back()-> with ('message', 'Product Updated Succesfully');
    }
}
