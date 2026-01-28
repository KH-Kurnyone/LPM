<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Kategori;

class MpengaduanloginController extends Controller
{
    public function index()
    {
        return view('master.masyarakat.kerangkalogin',[
            'datajenis' => Kategori::all(),
        ]);
        
    }

    public function login(Request $request)
    {
        $cek = $request->validate ([
            'username'      => 'required|string',
            'password'   => 'required'
        ]);

        if(Auth::attempt($cek)){
            $request->session()->regenerate();
            $level = auth()->user()->role;
            if ($level == 'masyarakat'){
                return redirect()->intended('/beranda');
            } else {
                return redirect()->intended('/loginaplikasi')->with('loginerror', 'Username/Password salah!');
            }
        } else {
            return back()->with('loginerror', 'Email/Password salah!');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/');
    }

}
