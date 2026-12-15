<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EipcController extends Controller
{
    public function redirectToProvider()
    {
        return Socialite::with('eipc')->redirect();
    }

    public function handleProviderCallback()
    {
        $user = Socialite::with('eipc')->user();
        $finduser = User::where('email', $user->email)->first();
        if($finduser){
            Auth::login($finduser);
            return redirect()->route('home');
        } else {
            $newUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'password' => Hash::make('super_long_eipc_password'),
            ]);
            $newUser->assignRole('user');
            Auth::login($newUser);
            return redirect()->route('home');
        }
    }
}
