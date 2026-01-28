<?php

namespace App\Http\Controllers;

use App\Models\Gambar;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\User;
Use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MprofilController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('lv_masyarakat.profil',[
            'riwayat' => Pengaduan::where('id_user',auth()->user()->id)->get(),
            'detailtanggapan' => Pengaduan::where('id')->first(),
            'gambar' => Gambar::where('id_pengaduan')->get(),
        ]);
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('lv_masyarakat.ubahpassword');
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
        
         return view('lv_masyarakat.detailpengaduan1',[
            'detailtanggapan' => Pengaduan::where('id',$id)->first(),
            'lihattanggapan' => Tanggapan::where('id_pengaduan', $id)->first(),
            'gambar' => Gambar::where('id_pengaduan', $id)->get(),
             'title' => 'tanggapan'
         ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('lv_masyarakat.detailpengaduan',[
            'detailtanggapan' => Pengaduan::where('id',$id)->first(),
            'gambar' => Gambar::where('id_pengaduan', $id)->get(),
             'title' => 'tanggapan'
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
         $isidata = $request->validate([
            'nik'           => 'required',
            'nama'          => 'required',
            'username'      => 'required',
            'no_telepon'    => 'required',
            'alamat'        => 'required',
        ]);
        User::where('id', $id)->update($isidata);
        return redirect('/profilpengguna')->with('informasi','Data berhasil diubah!');

        // $files = $request->file('foto');
        // if ($request->hasfile('foto')){
        //     $extension = $files->getClientOriginalExtension();
        //     $fileNameSave = 'img-galeri' . time() . '.' . $extension;
        //     $files->move(public_path('img-galeri'), $fileNameSave);
        //     $img = ['foto' => $fileNameSave];
        //     $filepic = public_path('img-galeri/' . $request->picture);
        //     File::delete($filepic);
        //     User::where('id', $id)->update($img);
        // }
        //     elseif ($request->nama || $request->email || $request->no_telepon || $request->role || $request->foto )
        // {    
        //     $update = $request->validate ([
        //         'nama' => 'required',
        //         'username' => 'required|unique:users',
        //         'no_telepon' => 'required|min:11',
        //         'alamat' => 'required',
        //     ]);
        //     User::where('id', $id)->update($update);
        // }

        // return redirect('/profilpengguna')->with('informasi','Data user berhasil diubah!');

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
                return redirect('/password')->with('informasi', 'Sesuaikan password baru dengan ulangi password!');
            } else {
                auth()->user()->update(['password' => bcrypt($request->passwordbaru)]);
                return redirect('/password')->with('info','Password telah diperbarui!');
            }
        } else
        {
            return redirect('/password')->with('informasi','Password salah!');
        }
    }
}
