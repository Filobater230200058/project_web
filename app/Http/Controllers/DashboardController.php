<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // لازم المستخدم يكون مسجل دخول
    }

    public function index()
    {
        $products = Product::all(); // جلب كل المنتجات من قاعدة البيانات
        return view('dashboard.index', compact('products'));
    }
}
