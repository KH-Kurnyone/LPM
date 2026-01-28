@extends('master.administrator.kerangka')
<title>LPM - Kotak Masuk</title>
@section('container')
    {{-- label --}}

    <div class="row">
        <div class="col-md-8">
            <h3 class="h3 mt-2 text-dark"><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                    fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                    <path
                        d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
                </svg> Kotak Masuk</h3>
        </div>
        {{-- end label --}}
        {{-- <form action="/kotakmasuk" method="GET">
        @csrf --}}


        {{-- <div class="col-md-4 col-lg-4 mt-1 mb-1">
            <div class="input-group">
                <select class="form-select" name="caristatus">
                    <option disabled selected hidden>-- Filter Status --</option>
                    <option value="ditinjau">Ditinjau</option>
                    <option value="proses">Proses</option>
                    <option value="selesai">Selesai</option>
                </select>
                <button class="btn btn-outline-secondary"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                        height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                        <path
                            d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                    </svg></button>
            </div>
        </div> --}}
        {{-- </form> --}}

        <!-- pencarian -->
        <div class="col-md-4 mt-1 mb-1">
            <form action="{{ url()->current() }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control input" name="cari" placeholder="Cari Pengaduan"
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

        {{-- <div class="col-md-4 mt-1 mb-1">
        <a href="/kotakmasuk" class="btn btn-primary">R</a>
    </div> --}}
    </div>

    {{-- end pencarian --}}

    @if (session()->has('informasi'))
        <div class="alert alert-info alert-dismissible fade show rounded-pill mt-2" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                class="bi bi-check2-circle" viewBox="0 0 16 16">
                <path
                    d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0z" />
                <path
                    d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0l7-7z" />
            </svg>
            {{ session('informasi') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    {{-- tabel header --}}
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-secondary">
                <th class="text-center" width="50px">No</th>
                <th class="text-center">Judul Pengaduan</th>
                <th class="text-center">Jenis Pengaduan</th>
                <th class="text-center">Tanggal Pengaduan</th>
                <th class="text-center" width="100px">Status</th>
                <th class="text-center" width="150px">Detail</th>
            </thead>
            @foreach ($pengaduan as $pengaduannya)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $pengaduannya->judul_pengaduan }}</td>
                    <td>{{ $pengaduannya->kategori->jenis_pengaduan }}</td>
                    <td class="text-center">{{ $pengaduannya->tanggal }}</td>
                    <td class="text-center">
                        {{-- <span class="badge rounded-pill bg-primary">{{ $pengaduannya->status_pengaduan }}</span> --}}
                        @if ($pengaduannya->status_pengaduan == 'ditinjau')
                            <span class="badge rounded-pill bg-primary">{{ $pengaduannya->status_pengaduan }}</span>
                        @elseif ($pengaduannya->status_pengaduan == 'proses')
                            <span class="badge rounded-pill bg-warning">{{ $pengaduannya->status_pengaduan }}</span>
                        @elseif ($pengaduannya->status_pengaduan == 'selesai')
                            <span class="badge rounded-pill bg-success">{{ $pengaduannya->status_pengaduan }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if ($pengaduannya->status_pengaduan == 'ditinjau')
                            <!-- button detail -->
                            <a href="/kotakmasuk/{{ $pengaduannya->id }}/edit" class="btn btn-primary"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="20" fill="currentColor"
                                    class="bi bi-list-ul" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                                </svg></a>
                        @endif

                        <!-- button delete -->
                        {{-- <form action="/kotakmasuk/{{ $pengaduannya->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin akan menghapus data ini?')"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="20" fill="currentColor"
                                    class="bi bi-trash3" viewBox="0 0 16 16">
                                    <path
                                        d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z" />
                                </svg></button>
                        </form> --}}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
