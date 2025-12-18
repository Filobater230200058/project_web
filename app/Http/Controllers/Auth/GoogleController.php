<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error','خطأ في تسجيل الدخول بجوجل: '.$e->getMessage());
        }

        // ابحث عن المستخدم أو أنشئه
        $user = User::where('google_id', $googleUser->getId())->first();

        if (!$user) {
            // لو في مستخدم بنفس الإيميل نربطه
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?? $googleUser->getNickname(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    // لو جدولك فيه password اجعل قيمة عشوائية أو nullable
                    'password' => bcrypt(Str::random(16)),
                ]);
            } else {
                $user->update(['google_id' => $googleUser->getId()]);
            }
        }

        Auth::login($user, true);

        return redirect()->intended('/home'); // عدّل الوجهة حسب مشروعك
    }
}
