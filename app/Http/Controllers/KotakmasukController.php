<?php

namespace App\Http\Controllers;

use App\Models\Gambar;
use App\Models\Kategori;
use Illuminate\Http\Request;
Use App\Models\Pengaduan;
use App\Models\User;

class KotakmasukController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $caristatus = $request->caristatus;
        
        $pencarian = Pengaduan::where('status_pengaduan','ditinjau')->latest();
        if(request('cari')){
            $pencarian->where('judul_pengaduan','like','%'.request('cari').'%');
        }

        return view('lv_administrator.kotakmasuk', [ 
            'title' => 'kotakmasuk',
            'pengaduan' => $pencarian->paginate(50),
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
    public function edit($id)
    {
        return view('lv_administrator.kotakmasukdet',[
            'detailpengaduan' => Pengaduan::where('id',$id)->first(),
            'gambar' => Gambar::where('id_pengaduan', $id)->get(),
             'title' => 'kotakmasuk'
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
    
        $update = $request->validate ([
            'status_pengaduan' => 'required'
        ]);

        Pengaduan::where('id', $id)->update($update);
        return redirect('/kotakmasuk')->with('informasi','Status berhasil diubah!, silahkan cek tanggapan.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Pengaduan::where('id', $id)->delete();
        return redirect('/kotakmasuk')->with('informasi','Data berhasil dihapus!');
    }
}
