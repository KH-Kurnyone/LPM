<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use App\Models\Kategori;
class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return view('lv_administrator.jenispengaduan',[
        //     'jenis' => Kategori::all(),
        //     'title' => 'jenis'
        // ]);
        $pencarian = Kategori::orderBy('created_at', 'desc')->latest();
        if(request('cari')){
            $pencarian->where('jenis_pengaduan','like','%'.request('cari').'%');
        }

        return view('lv_administrator.jenispengaduan', [
            'title' => 'jenis',
            'jenis' => $pencarian->paginate(50)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('lv_administrator.jenisadd', [
            'title' => 'jenis'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_pengaduan' => 'required',
        ]);
            Kategori::create($data);

            return redirect('/jenispengaduan')->with('informasi','Data jenis berhasil ditambahkan!');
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
        return view('lv_administrator.jenisedit', [
            'jenis' => Kategori::all(),
            'editjenis' => Kategori::where('id', $id)->first(),
            'title' => 'jenis'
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
        $isidata = $request->validate ([
            'jenis_pengaduan' => 'required|unique:kategoris',
        ]);
        Kategori::where('id', $id)->update($isidata);
        return redirect('/jenispengaduan')->with('informasi','Data user berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Kategori::where('id', $id)->delete();
        return redirect('/jenispengaduan')->with('informasi','Data berhasil dihapus!');
    }
}
