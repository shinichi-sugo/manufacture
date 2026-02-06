<?php

namespace App\Livewire\Admin;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class Login extends AbstractComponent
{
    public function mount()
    {
    }

    public function auth()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        Socialite::driver('google')->user();
        $googleUser = Socialite::driver('google')->user();
        $userInfoArr = $googleUser->getRaw();
        $user = User::firstOrCreate([
            'email' => $userInfoArr['email'],
        ], [
            'family_name' => $googleUser['family_name'],
            'given_name' => $googleUser['given_name'],
            'picture' => $googleUser['picture'],
            'google_id' => $googleUser['sub'],
        ]);
        Auth::guard('admin')->login($user);
        $url = Session::pull('login.redirect.url');
        if ($url) {
            return redirect($url);
        } else {
            return redirect('/');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    public function render()
    {
        return view('livewire.admin.login');
    }
}
