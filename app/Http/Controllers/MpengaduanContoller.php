<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\Gambar;
use Illuminate\Http\Request;

class MpengaduanContoller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('master.masyarakat.kerangka1',[
            'datajenis' => Kategori::all(),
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
        $data = $request-> validate([
            'judul_pengaduan' => 'required',
            'id_kategori' => 'required',
            'id_user' => 'required',
            'tanggal' =>'required',
            'alamat' => 'required',
            'isi_laporan' => 'required',
            'foto' => 'required',
        ]);
            Pengaduan::create($data);

        $gambar = Pengaduan::latest()->first();
        $files = $request->file('foto');

        foreach ($files as $multifiles) {
            if ($request->hasfile('foto')) {
                $nama = hexdec(uniqid());
                $ekstensi = strtolower($multifiles->getClientOriginalExtension());
                $filenamesave = $nama.'.'.$ekstensi;
                $multifiles->move('img-galeri', $filenamesave);
                Gambar::create([
                    'id_pengaduan' =>$gambar->id,
                    'gambar' =>$filenamesave
                ]);
            }
        }
            return redirect('/beranda');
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
        //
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
        //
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
}
