<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller {
    public function showRegister() {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.register');
    }
    public function register(Request $request) {
        $request->validate([
            'name'     => ['required','string','max:100'],
            'email'    => ['required','email','unique:users,email'],
            'password' => ['required','confirmed',Password::min(8)],
        ]);
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => 'user',
        ]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('home')->with('success','Selamat datang, '.$user->name.'!');
    }
}
