<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
 public function show(){return view('auth.login');}
 public function login(Request $request){$data=$request->validate(['email'=>'required|email','password'=>'required|string']); if(!Auth::attempt($data) || !Auth::user()->is_admin){Auth::logout();return back()->withErrors(['email'=>'Invalid admin credentials.']);} $request->session()->regenerate();return redirect()->intended('/permits');}
 public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect('/login');}
}
