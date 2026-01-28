<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
Use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function dashboard()
    {
        $masyarakat = User::where('role','masyarakat')->count();
        $kotakmasuk = Pengaduan::all()->count();
        $ditinjau = Pengaduan::where('status_pengaduan','ditinjau')->count();
        $proses = Pengaduan::where('status_pengaduan','proses')->count();
        $selesai = Pengaduan::where('status_pengaduan','selesai')->count();

        return view('lv_administrator.dashboard',[
            'datamasyarakat' => $masyarakat,
            'datakotakmasuk' => $kotakmasuk,
            'dataditinjau' => $ditinjau,
            'dataproses' => $proses,
            'dataselesai' => $selesai,
            'title' => 'dashboard'
        ]);
    }

    // public function profil()
    // {
    //     return view('lv_administrator.profil',[
    //         'title' => 'profil'
    //     ]);
    // }

    
    public function index()
    {
        return view('lv_administrator.login');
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
            if ($level == 'administrator'){ 
                return redirect()->intended('/dashboard')->with('informasi','Selamat datang');
            } elseif($level == 'petugas'){
                return redirect()->intended('/dashboard')->with('informasi','Selamat datang');
            }else {
                return redirect()->intended('/loginadmin')->with('error','Akun tidak terdaftar sebagai Admin/Petugas!');
            }
        } else {
            return back()->with('loginerror', 'Username/Password salah!');
        }
    }


    //masyarakat
    public function loginmasyarakat()
    {
        return view('lv_masyarakat.login');
    }

    public function register()
    {
        return view('lv_masyarakat.daftar');
    }

    public function daftar(Request $request)
    {

        $isidata = $request->validate([
                'nik'           => 'required|min:16|max:16|unique:users',
                'nama'          => 'required',
                'username'      => 'required|unique:users',
                'password'      => 'required',
                'jk'            => 'required',
                'no_telepon'    => 'required|min:11',
                'alamat'        => 'required'
            ]);
        $isidata['password'] = bcrypt($isidata['password']);
        User::create($isidata);
        return redirect('/daftar')->with('informasi','Akun berhasil terdaftar!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/loginadmin');
    }

}
