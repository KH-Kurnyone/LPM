<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Gate::allows('administrator')) {
            $pencarian = User::where('role', 'administrator')->orWhere('role', 'petugas');
            if (request('cari')) {
                $pencarian->where('nama', 'like', '%' . request('cari') . '%');
            }

            return view('lv_administrator.user', [
                'title' => 'user',
                'user' => $pencarian->paginate(20)
            ]);
        }
        return back();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('administrator')) {
            return view('lv_administrator.adduser', [
                'title' => 'user'
            ]);
        }
        return back();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       

        $files = $request->file('foto');
        if ($request->hasFile('foto')) {
            $fileextension       = $request->file('foto')->getClientOriginalExtension();
            $filenamesave        = pathinfo($fileextension, PATHINFO_FILENAME);
            $extension           = $files->getClientOriginalExtension();
            $filesave            = 'img-galeri' . time() . '.' . $extension;
            $files->move('img-galeri', $filesave);

            User::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => bcrypt($request->password),
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'foto' => $filesave,
                'role' => $request->role,
                'jk' => $request->jk,
            ]);
        }  
            // $isidata = $request->validate ([
            //     'nama' => 'required',
            //     'username' => 'required',
            //     'password' => 'required',
            //     'no_telepon' => 'required',
            //     'alamat' => 'required',
            //     'foto' => 'required',
            //     'role' => 'required',
            //     'jk' => 'required',
            // ]);
            // $isidata['password'] = bcrypt($isidata['password']);
            // $isidata['foto'] = $filesave;
            // User::create($isidata);
        return redirect('/user')->with('informasi', 'Data user berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (Gate::allows('administrator')) {
            return view('lv_administrator.userdetail', [
                'detailuser' => User::where('id', $id)->first(),
                'title' => 'user'
            ]);
        }
        return back();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (Gate::allows('administrator')) {
            return view('lv_administrator.useredit', [
                'edituser' => User::where('id', $id)->first(),
                'title' => 'user'
            ]);
        }
        return back();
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
        //     // 'password' => bcrypt($request->password),
        //     'no_telepon' => $request->no_telepon,
        //     'foto' => $request->foto,
        //     'role' => $request->role,
        // ];
        // User::where('id', $id)->update($isidata);

        $files = $request->file('foto');
        if ($request->hasfile('foto')) {
            $extension = $files->getClientOriginalExtension();
            $fileNameSave = 'img-galeri' . time() . '.' . $extension;
            $files->move(public_path('img-galeri'), $fileNameSave);
            $img = ['foto' => $fileNameSave];
            $filepic = public_path('img-galeri/' . $request->picture);
            File::delete($filepic);
            User::where('id', $id)->update($img);
        } elseif ($request->nama || $request->username || $request->no_telepon || $request->role || $request->foto) {
            $update = [
                'nama' => $request->nama,
                'username' => $request->username,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'role' => $request->role,
                'jk' => $request->jk,
            ];
            User::where('id', $id)->update($update);
        }

        return redirect('/user')->with('informasi', 'Data user berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect('/user')->with('informasi', 'Data berhasil dihapus!');
    }
}
