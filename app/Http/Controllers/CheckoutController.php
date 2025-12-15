<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;


class CheckoutController extends Controller
{
    public function checkout()
    {
        $user = Auth::user();
        $billing = null;
        
        if ($user) {
            $billing = Billing::where('user_id', $user->user_id)->first();
        }
        
        return view('checkout', [
            'user' => $user,
            'billing' => $billing
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'cart'=>'required|array|min:1',
            'payment_mode'=>'required|string',
        ]);
        $user = Auth::user();

        if(!$user)
            return response()->json([
                'success'=>false,'message'=>'not loged in'
            ]);
$cart = $request->cart;
$total = 0;
         foreach ( $cart as $item ) {
            if (!isset($item['product_price'],$item['quantity'])) {
                return response()->json([
                    'success'=>false,'message'=>'invalid cart data'
                ]);
            }
            $total += $item['product_price'] * $item['quantity'];
         }

         $year = now()->format('Y');
         // Get the latest order number for the current year
         $lastOrder = Order::where('order_no', 'like', 'ORD' . $year . '%')
             ->orderBy('order_no', 'desc')
             ->first();
             
         // Generate a new order number
         $sequence = 1;
         if ($lastOrder) {
             $lastSequence = intval(substr($lastOrder->order_no, -3));
             $sequence = $lastSequence + 1;
         }
         $orderNo = 'ORD' . $year . str_pad($sequence, 3, '0', STR_PAD_LEFT);


         $order = Order::create([
            'user_id' => $user->id,
            'order_no' => $orderNo,
            'status' => 'pending',
            'payment_mode' => $request->payment_mode,
            'total' => $total,
         ]);


         foreach ( $cart as $item ) {


            if (!isset($item['product_price'],$item['quantity'],$item['image_url'],$item['product_name']))
                 {
                  continue;
                 }
            OrderItem::create([
                'order_id' => $order->order_id,
                'image' => $item['image_url'],
                'name' => $item['product_name'],
                'price' => $item['product_price'],
                'qty' => $item['quantity'],
                'total' => $item['product_price'] * $item['quantity'],
            ]);
         }

     return response()->json(['success' => true,'order_id' => $order->order_id]);

    }
}
