<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // جلب الطلبات الخاصة بالعميل الحالي فقط
        $orders = Order::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('customers.orders', compact('orders'));
    }
}