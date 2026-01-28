<?php

namespace App\Http\Controllers;

use App\Models\Gambar;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Tanggapan;

class TanggapanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return view('lv_administrator.tanggapan',[
        //     'tanggapan' => Pengaduan::all(),            
        //     'title' => 'tanggapan'
        // ]);

        $pencarian = Pengaduan::where('status_pengaduan', 'proses')->orWhere('status_pengaduan', 'selesai')->latest();
        // if (request('cari')) {
        //     $pencarian->where('judul_pengaduan', 'like', '%' . request('cari') . '%');
        // }

        return view('lv_administrator.tanggapan', [
            'title' => 'tanggapan',
            'tanggapan' => $pencarian->paginate(20),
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
        // $data = [
        //     'id_user' => $request->id_user,
        //     'id_pengaduan' => $request->id_pengaduan,
        //     'isi_tanggapan' => $request->isi_tanggapan,
        //     'tanggal' => $request->tanggal,
        // ];
        $data = $request->validate([
            'id_user' => 'required',
            'id_pengaduan' => 'required',
            'isi_tanggapan' => 'required',
        ]);
        Tanggapan::create($data);

        $status = [
            'status_pengaduan' => 'selesai',
        ];
        Pengaduan::where('id', $request->updatestatus)->update($status);

        return redirect('/tanggapan')->with('informasi','Data berhasil ditanggapi!');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view('lv_administrator.tanggapandet1',[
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
        return view('lv_administrator.tanggapandet', [
            'detailpengaduan' => Pengaduan::where('id', $id)->first(),
            'gambar' => Gambar::where('id_pengaduan', $id)->get(),
            'idpengaduan' => $id,
            'title' => 'tanggapan',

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
        Tanggapan::where('id', $id)->delete();
        Pengaduan::where('id', $id)->delete();
        return redirect('/tanggapan')->with('informasi','Data berhasil dihapus!');
    }
}
