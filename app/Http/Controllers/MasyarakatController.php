<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class MasyarakatController extends Controller
{
    public function datamasyarakat()
    {
        if (Gate::allows('administrator')) {
            $pencarian = User::where('role', 'masyarakat')->latest();
            if (request('cari')) {
                $pencarian->where('nama', 'like', '%' . request('cari') . '%');
            }

            return view('lv_administrator.masyarakat', [
                'title' => 'masyarakat',
                'user' => $pencarian->paginate(50),
                'datamasyarakat' => Pengaduan::all()
            ]);
        }
        return back();
    }

    public function show($id)
    {
        if (Gate::allows('administrator')) {
            return view('lv_administrator.masyarakatdetail', [
                'detailmasyarakat' => User::where('id', $id)->first(),
                'riwayatpengaduan' => Pengaduan::where('id_user', $id)->get(),
                'title' => 'masyarakat'
            ]);
        }
        return back();
    }

    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect('/datamasyarakat')->with('informasi', 'Data berhasil dihapus!');
    }
}
