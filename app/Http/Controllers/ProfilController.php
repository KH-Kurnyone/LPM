<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
Use Illuminate\Support\Facades\File;


class ProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('lv_administrator.profil',[
            // 'edituser' => User::where('id',auth()->user()->id)->get(),
            'title' => 'profil'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        return view('lv_administrator.ubahpassword', [
            'title' => 'profil'
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // $isidata = [
        //     'nama' => $request->nama,
        //     'email' => $request->email,
        //     'no_telepon' => $request->no_telepon,
        //     'alamat' => $request->alamat,
        // ];
        // User::where('id', $id)->update($isidata);
        // return redirect('/profil');

        $files = $request->file('foto');
        if ($request->hasfile('foto')){
            $extension = $files->getClientOriginalExtension();
            $fileNameSave = 'img-galeri' . time() . '.' . $extension;
            $files->move(public_path('img-galeri'), $fileNameSave);
            $img = ['foto' => $fileNameSave];
            $filepic = public_path('img-galeri/' . $request->picture);
            File::delete($filepic);
            User::where('id', $id)->update($img);
        }
            elseif ($request->nama || $request->email || $request->no_telepon || $request->foto )
        {    
            $update = [
                'nama' => $request->nama,
                'username' => $request->username,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                // 'role' => $request->role
            ];
            User::where('id', $id)->update($update);
        }

        return redirect('/profil')->with('informasi','Data user berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function ubahpassword(Request $request)
    {
        $request->validate([
            'passwordlama' => ['required'],
            'passwordbaru' => ['required','min:5'],
            'ulangipassword' => ['required','min:5'],
        ]);

        if (Hash::check($request->passwordlama, auth()->user()->password))
        {
            if ($request->passwordbaru != $request->ulangipassword)
            {
                return redirect('/ubahpassword')->with('informasi', 'Sesuaikan password baru dengan ulangi password!');
            } else {
                auth()->user()->update(['password' => bcrypt($request->passwordbaru)]);
                return redirect('/profil')->with('informasi','Password telah diperbarui!');
            }
        } else
        {
            return redirect('/ubahpassword')->with('informasi','Password salah!');
        }
    }
}
