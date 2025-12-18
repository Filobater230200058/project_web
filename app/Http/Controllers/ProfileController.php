<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class ProfileController extends Controller
{
    /**
     * عرض صفحة تعديل البروفايل
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * تحديث بيانات المستخدم
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
        ]);

        $user = $request->user();
        $user->update($request->only('name', 'email'));

        return Redirect::route('profile.edit')->with('status', 'Profile updated successfully!');
    }

    /**
     * إضافة رصيد إلى الحساب
     */
    public function addFunds(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $user = $request->user();
        
        // التأكد من أن المستخدم عميل
        if ($user->role !== 'customer') {
            return Redirect::back()->with('error', 'Only customers can add funds to their balance!');
        }

        // إضافة الرصيد
        $amount = $request->input('amount');
        $user->increment('balance', $amount);

        return Redirect::back()->with('status', 'Successfully added $' . number_format($amount, 2) . ' to your balance! Your new balance is $' . number_format($user->balance, 2));
    }

    /**
     * حذف الحساب
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
