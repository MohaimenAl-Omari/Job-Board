<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function create()
    {
        return view('auth.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $credentionls = $request->only(['password' , 'email']);
        $remember = $request->filled('remember');
        if(Auth::attempt($credentionls, $remember)){
            return redirect()->intended('/');
        }else {
            return redirect()->back()->with('error' , 'Invalied credentionals.');
        }
    }
    public function destroy()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect ('/');
    }
}
