@extends('master.administrator.kerangka')
<title>LPM - Laporan</title>
@section('container')
    {{-- label --}}
    <div class="row">
        <div class="col-md-7">
            <h3 class="h3 mt-2 text-dark"><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                    fill="currentColor" class="bi bi-journal-text" viewBox="0 0 16 16">
                    <path
                        d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z" />
                    <path
                        d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2z" />
                    <path
                        d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1z" />
                </svg> Laporan</h3>
        </div>
        {{-- end label --}}

        {{-- pencarian --}}
        <div class="col-md-4 mt-1 mb-1">
            <form action="{{ url()->current() }}" method="GET">

                <div class="input-group">
                    <input type="text" class="form-control input" name="cari" placeholder="Cari laporan"
                        autocomplete="off" value="{{ request('cari') }}">
                    <button class="btn btn-outline-secondary input px-3"><svg xmlns="http://www.w3.org/2000/svg"
                            width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path
                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                        </svg>
                    </button>
                </div>

            </form>
        </div>

        {{-- button reset --}}
        <div class="col-1 mt-1 mb-1">
            <a href="/laporan" class="btn btn-outline-secondary fs-4"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>

    </div>
    {{-- end pencarian --}}

    {{-- <div class="col-md-3 col-lg-3">
                    <label for="">Cari Berdasarkan Petugas</label>
                    <select class="form-select mb-2" name="caripetugas">
                        @foreach ($datapetugas as $data)
                            <option disabled selected hidden>-- Filter petugas --</option>
                            <option value="{{ $data->id }} {{ $data->id == request('id_user') ? 'selected' : '' }}">
                                {{ $data->nama }} - {{ $data->role }}</option>
                        @endforeach
                    </select>
                </div> --}}

    <form action="/laporan" method="GET">
        @csrf
        <div class="card border-dark" style="border-radius: 5px;">
            <div class="mx-3 my-3 row">
                
                <div class="col-md-4 col-lg-4">
                    <label for="">Dari Tanggal</label>
                    <input type="date" class="form-control mb-2" name="tanggal_awal">
                </div>

                <div class="col-md-4 col-lg-4">
                    <label for="">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="tanggal_akhir">
                </div>

                <div class="col-md-4 col-lg-4">
                    <label for="">Cari Berdasarkan Status</label>
                    <select class="form-select" name="caristatus">
                        <option disabled selected hidden>-- Filter Status --</option>
                        <option value="ditinjau">Ditinjau</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>
            <div class="d-md-flex justify-content-end mx-4 mb-3">
                <button class="btn btn-primary" style="padding: 5px 50px;">Konfirmasi</button>
            </div>
        </div>
    </form>

    {{-- tabel header --}}
    <div class="card border-dark" style="border-radius: 5px;">
        <div class="row">
            <div class="mx-3 mt-3 col-12">
                <form action="/laporan/create" method="GET" class="d-inline">
                    @csrf
                    <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
                    <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
                    <input type="hidden" name="caristatus" value="{{ request('caristatus') }}">
                    <button class="btn btn-primary" style="padding: 5px 30px;">Cetak Laporan</button>
                </form>

            </div>
        </div>
        <div class="table-responsive mx-3 my-3">
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <th class="text-center" width="50px">No</th>
                    <th class="text-center">Pelapor</th>
                    <th class="text-center">Judul Pengaduan</th>
                    <th class="text-center">Jenis Pengaduan</th>
                    <th class="text-center">Tanggal Pengaduan</th>

                    <th class="text-center" width="100px">Status</th>
                </thead>
                @foreach ($datalaporan as $data)
                    {{-- @if ($data->status_pengaduan !== 'selesai') --}}
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $data->user->nama }}</td>
                        <td>{{ $data->judul_pengaduan }}</td>
                        <td class="text-center">{{ $data->kategori->jenis_pengaduan }}</td>
                        <td class="text-center">{{ $data->tanggal }}</td>

                        <td class="text-center">
                            @if ($data->status_pengaduan == 'proses')
                                <span class="badge rounded-pill bg-warning">{{ $data->status_pengaduan }}</span>
                            @elseif ($data->status_pengaduan == 'selesai')
                                <span class="badge rounded-pill bg-success">{{ $data->status_pengaduan }}</span>
                            @elseif ($data->status_pengaduan == 'ditinjau')
                                <span class="badge rounded-pill bg-primary">{{ $data->status_pengaduan }}</span>
                            @endif
                        </td>
                    </tr>
                    {{-- @endif --}}
                @endforeach
            </table>
        </div>

        {{-- <div class="border-bottom border-dark mx-3"></div>

            <div class="table-responsive mx-3 my-3">
                <table class="table table-bordered">
                    <thead class="table-secondary">
                        <th class="text-center" width="50px">No</th>
                        <th class="text-center">Penanggap</th>
                        <th class="text-center">Judul Pengaduan</th>

                        <th class="text-center">Tanggal Pengaduan</th>
                        <th class="text-center">Tanggal Ditanggapi</th>
                        <th class="text-center" width="100px">Status</th>
                    </thead>
                    @foreach ($datalaporan as $data)
                    @if ($data->status_pengaduan == 'selesai')
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $data->user->nama }}</td>
                            <td>{{ $data->judul_pengaduan }}</td>

                            <td class="text-center">{{ $data->tanggal }}</td>
                            <td class="text-center">{{ $data->tanggal }}</td>
                            <td class="text-center">
                                @if ($data->status_pengaduan == 'proses')
                                    <span class="badge rounded-pill bg-warning">{{ $data->status_pengaduan }}</span>
                                @elseif ($data->status_pengaduan == 'selesai')
                                    <span class="badge rounded-pill bg-success">{{ $data->status_pengaduan }}</span>
                                @elseif ($data->status_pengaduan == 'ditinjau')
                                    <span class="badge rounded-pill bg-primary">{{ $data->status_pengaduan }}</span>
                                @endif
                            </td>
                        </tr>
                    @endif
                    @endforeach
                </table>
            </div> --}}

    </div>
@endsection
