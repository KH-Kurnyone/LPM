<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (Gate::allows('administrator'))
        {
        
        $tanggal_awal = $request->tanggal_awal;
        $tanggal_akhir = $request->tanggal_akhir;
        $caristatus = $request->caristatus;

        $laporan = Pengaduan::with(['tanggapan', 'user'])->latest();

        if (request('caristatus')){
            $laporan = Pengaduan::where('status_pengaduan', $caristatus);
        }

        // if (request('caripetugas')){
        //     $laporan = Pengaduan::with('tanggapan')->where('id_user', $caripetugas);
        // }

        // if (request('tanggal_awal')) {
        //     $laporan = Pengaduan::with('tanggapan')->whereBetween('tanggal',[$tanggal_awal, $tanggal_akhir])->where('id_user', $caripetugas)->latest();
        // }

        if (request('tanggal_awal')) {
            $laporan = Pengaduan::with('tanggapan')->whereBetween('tanggal',[$tanggal_awal, $tanggal_akhir]);
        }

        if(request('cari')){
            $laporan->where('judul_pengaduan','like','%'.request('cari').'%');
        }

        return view('lv_administrator.laporan',[
            // 'datapetugas' => User::where('role', 'administrator')->orWhere('role','petugas')->get(),
            'datalaporan' =>$laporan->get(),
            'title' => 'laporan'
        ]);   
    }
    return back();
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if (Gate::allows('administrator'))
        {
        $ditinjau = Pengaduan::where('status_pengaduan','ditinjau')->count();
        $proses = Pengaduan::where('status_pengaduan','proses')->count();
        $selesai = Pengaduan::where('status_pengaduan','selesai')->count();

        $tanggal_awal = $request->tanggal_awal;
        $tanggal_akhir = $request->tanggal_akhir;
        $caristatus = $request->caristatus;

        $laporan = Pengaduan::with(['tanggapan', 'user'])->latest();

        if (request('caristatus')){
            $laporan = Pengaduan::where('status_pengaduan', $caristatus);
        }

        if (request('tanggal_awal')) {
            $laporan = Pengaduan::with('tanggapan')->whereBetween('tanggal',[$tanggal_awal, $tanggal_akhir]);
        }

        if(request('cari')){
            $laporan->where('judul_pengaduan','like','%'.request('cari').'%');
        }

        return view('lv_administrator.print',[
            'datalaporan' =>$laporan->get(),
            'dataditinjau' => $ditinjau,
            'dataproses' => $proses,
            'dataselesai' => $selesai,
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
