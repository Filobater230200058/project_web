<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // التحقق من أن المستخدم هو admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // جلب جميع المستخدمين
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function customers()
    {
        // التحقق من أن المستخدم هو admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // جلب جميع العملاء
        $customers = User::where('role', 'customer')->get();
        return view('users.customers', compact('customers'));
    }

    public function edit(User $user)
    {
        // التحقق من أن المستخدم هو admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // التحقق من أن المستخدم هو admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:customer,employee,admin',
        ]);

        $user->update($request->only('name', 'email', 'role'));

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }
}