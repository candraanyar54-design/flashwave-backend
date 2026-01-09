<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    /**
     * index
     */
    public function index()
    {
        $carts = Cart::with('product')
            ->where('customer_id', auth()->guard('api')->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'List Data Cart',
            'cart'    => $carts
        ]);
    }

    /**
     * store (FINAL & BENAR)
     */
    public function store(Request $request)
{
    $cart = Cart::where('product_id', $request->product_id)
        ->where('customer_id', auth()->guard('api')->user()->id)
        ->first();

    if ($cart) {
        // JIKA ADA → TAMBAH 1 SAJA
        $cart->increment('quantity');
    } else {
        // JIKA BARU → PAKSA 1
        Cart::create([
            'product_id'  => $request->product_id,
            'customer_id' => auth()->guard('api')->user()->id,
            'quantity'    => 1, // 🔥 PAKSA 1
            'price'       => $request->price,
            'weight'      => $request->weight
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Success Add To Cart'
    ]);
}

    /**
     * getCartTotal (FINAL)
     */
    public function getCartTotal()
    {
        $total = Cart::where('customer_id', auth()->guard('api')->user()->id)
            ->select(DB::raw('SUM(price * quantity) as total'))
            ->value('total');

        return response()->json([
            'success' => true,
            'message' => 'Total Cart Price',
            'total'   => (int) $total
        ]);
    }

    /**
     * getCartTotalWeight (FINAL)
     */
    public function getCartTotalWeight()
    {
        $weight = Cart::where('customer_id', auth()->guard('api')->user()->id)
            ->select(DB::raw('SUM(weight * quantity) as total'))
            ->value('total');

        return response()->json([
            'success' => true,
            'message' => 'Total Cart Weight',
            'total'   => (int) $weight
        ]);
    }

    /**
     * removeCart
     */
    public function removeCart(Request $request)
    {
        Cart::where('id', $request->cart_id)
            ->where('customer_id', auth()->guard('api')->user()->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Remove Item Cart',
        ]);
    }

    /**
     * removeAllCart
     */
    public function removeAllCart()
    {
        Cart::where('customer_id', auth()->guard('api')->user()->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Remove All Item in Cart',
        ]);
    }
}
