@extends('master.administrator.kerangka')
<title>LPM - Tanggapan</title>
@section('container')
    {{-- Label --}}
    <div class="row">
        <div class="col-md-8">
            <h3 class="h3 mt-2 text-dark"><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                    fill="currentColor" class="bi bi-chat-dots-fill" viewBox="0 0 16 16">
                    <path
                        d="M16 8c0 3.866-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7zM5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                </svg> Tanggapan</h3>
        </div>
        {{-- end label --}}

        <!-- pencarian -->
        <div class="col-md-4 mt-1 mb-1">
            <form action="{{ url()->current() }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control input" name="" placeholder="Cari Pengaduan"
                        autocomplete="off" value="">
                    <button class="btn btn-outline-secondary input px-3"><svg xmlns="http://www.w3.org/2000/svg"
                            width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path
                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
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
                {{-- <th class="text-center">Tanggal Ditanggapi</th> --}}
                <th class="text-center" width="100px">Status</th>
                <th class="text-center">Aksi</th>
            </thead>
            @foreach ($tanggapan as $tanggapannya)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $tanggapannya->judul_pengaduan }}</td>
                    <td>{{ $tanggapannya->kategori->jenis_pengaduan }}</td>
                    <td class="text-center">{{ $tanggapannya->tanggal }}</td>
                    {{-- <td class="text-center">-</td> --}}
                    <td class="text-center">
                        @if ($tanggapannya->status_pengaduan == 'proses')
                            <span class="badge rounded-pill bg-warning">{{ $tanggapannya->status_pengaduan }}</span>
                        @elseif ($tanggapannya->status_pengaduan == 'selesai')
                            <span class="badge rounded-pill bg-success">{{ $tanggapannya->status_pengaduan }}</span>
                        @endif
                    </td>
                    <td class="text-center">

                        @if ($tanggapannya->status_pengaduan == 'proses')
                        <!-- button detail -->
                        <a href="/tanggapan/{{ $tanggapannya->id }}/edit" class="btn btn-primary"><svg
                                xmlns="http://www.w3.org/2000/svg" width="15" height="20" fill="currentColor"
                                class="bi bi-list-ul" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                            </svg></a>
                        @endif
                        @if ($tanggapannya->status_pengaduan == 'selesai')
                        <!-- button detail -->
                        <a href="/tanggapan/{{ $tanggapannya->id }}" class="btn btn-primary"><svg
                                xmlns="http://www.w3.org/2000/svg" width="15" height="20" fill="currentColor"
                                class="bi bi-list-ul" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                            </svg></a>
                        @endif        

                        <!-- button delete -->
                        {{-- <form action="/tanggapan/{{ $tanggapannya->id }}" method="POST" class="d-inline">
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
