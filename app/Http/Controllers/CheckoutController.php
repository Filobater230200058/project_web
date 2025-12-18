<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class CheckoutController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $user = auth()->user();
        $quantity = $request->input('quantity', 1);

        if($user->role !== 'customer') {
            abort(403, 'Unauthorized');
        }

        // التحقق من صحة الكمية
        if ($quantity < 1) {
            return redirect()->back()->with('error', 'Please select a valid quantity!');
        }

        // التحقق من توفر الكمية
        if ($product->quantity < $quantity) {
            return redirect()->back()->with('error', 'Sorry, only ' . $product->quantity . ' items available in stock!');
        }

        // حساب السعر الإجمالي
        $totalPrice = $product->price * $quantity;

        // التحقق من توفر الرصيد
        if ($user->balance < $totalPrice) {
            return redirect()->back()->with('error', 'Sorry, you do not have enough balance to purchase ' . $quantity . ' items! You need $' . number_format($totalPrice, 2) . ' but you only have $' . number_format($user->balance, 2));
        }

        // إنشاء طلب
        Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'Pending',
        ]);

        // تقليل الكمية
        $product->decrement('quantity', $quantity);

        // تقليل رصيد العميل
        $user->decrement('balance', $totalPrice);

        return redirect()->back()->with('success', 'You bought ' . $quantity . ' x ' . $product->name . ' successfully! Your remaining balance is $' . number_format($user->balance, 2));
    }
}