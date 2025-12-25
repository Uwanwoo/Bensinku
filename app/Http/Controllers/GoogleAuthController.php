<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(){
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle(){
        try{
            $google_user = Socialite::driver('google')->user();
            
            // Cek apakah user dengan google_id sudah ada
            $user = User::where('google_id', $google_user->getId())->first();

            // Jika tidak ada, cek apakah user dengan email sudah ada
            if (!$user) {
                $user = User::where('email', $google_user->getEmail())->first();
                
                // Jika user dengan email sudah ada, update google_id
                if ($user) {
                    $user->update([
                        'google_id' => $google_user->getId()
                    ]);
                } else {
                    // Jika user belum ada, buat user baru
                    $user = User::create([
                        'name' => $google_user->getName(),
                        'email' => $google_user->getEmail(),
                        'google_id' => $google_user->getId(),
                        'email_verified_at' => now()
                    ]);
                }
            }

            Auth::login($user);
            
            request()->session()->regenerate();

            return redirect()->route('refuels.index');
        }catch (\Throwable $th){
            dd('something went wrong!'. $th->getMessage());
        }
    }
}
