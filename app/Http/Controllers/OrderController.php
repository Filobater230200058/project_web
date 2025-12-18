<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        if(auth()->user()->role !== 'admin' && auth()->user()->role !== 'employee') {
            abort(403, 'Unauthorized');
        }

        $orders = Order::with('user', 'product')->latest()->get();
        return view('orders.index', compact('orders'));
    }
}