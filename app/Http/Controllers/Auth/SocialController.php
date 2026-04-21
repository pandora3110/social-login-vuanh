<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Đăng nhập thất bại!');
        }

        $user = User::updateOrCreate([
            'email' => $socialUser->getEmail(),
        ], [
            'name' => $socialUser->getName(),
            'avatar' => $socialUser->getAvatar(),
            'provider_name' => $provider,
            'provider_id' => $socialUser->getId(),
            'student_id' => '23810310237', // Mã sinh viên của bạn
            'password' => null,
        ]);

        Auth::login($user);
        return redirect('/profile'); // Sau khi login xong quay về trang chủ
    }
}