<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if(session('admin_authenticated'))
        {
            return redirect('/');
        }
        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $request->validate(['passphrase' => 'required']);

        if($request->input('passphrase') === 'admin') {
            $request->session()->put('admin_authenticated', true);
            return redirect()->route('products.index')->with('success', 'Successfully logged in.');
        }

        return back()->withErrors(['error' => 'Passphrase incorrect.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_authenticated');
        return redirect()->route('products.index')->with('success', 'Log out successfully');
    }
}
