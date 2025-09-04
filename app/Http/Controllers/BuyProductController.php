<?php

namespace App\Http\Controllers;


use App\Models\BuyProduct;
use App\Models\Product;
use PDF;

use Illuminate\Http\Request;

class BuyProductController extends Controller
{
    public function create($id){
        $product = Product::findOrFail($id);
        return view('home.buyProduct', compact('product'));
    }


    public function store(Request $request, $id)
{
    // Validate the form input first
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|max:255',
        'address' => 'required|string|max:500',
        'phone'   => 'required|numeric|digits_between:8,15', // phone must be numbers only
    ]);

    // Find the product
    $product = Product::findOrFail($id);

    // Create new BuyProduct
    $buyProduct = new BuyProduct;
    $buyProduct->name = $request->name;
    $buyProduct->email = $request->email;
    $buyProduct->adress = $request->address;
    $buyProduct->phone = $request->phone;

    $buyProduct->product_title = $product->title;
    $buyProduct->price = $product->discount_price ?? $product->price; // fallback if no discount price
    $buyProduct->image = $product->image;
    $buyProduct->product_id = $product->id;

    $buyProduct->save();

    return redirect()->route('home', ['id' => $buyProduct->id])
                     ->with('success', 'Your order has been placed successfully!');
}


    public function guest(){
        $buyorder = BuyProduct::all();

        return view('admin.guestOrder', compact('buyorder'));
    }

    public function print_pdf($id){

        $order=BuyProduct::find($id);
        
        $pdf=PDF::loadview('admin.pdf1', compact('order'));

        return $pdf->download('order_details.pdf');
    }

    public function receipt_pdf($id){

        $buy=BuyProduct::find($id);
        
        $pdf=PDF::loadview('home.receipt', compact('buy'));

        return $pdf->download('order_details.pdf');
    }
}
