@extends('master.administrator.kerangka')
<title>LPM - User</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8">
        <h4 class="mt-2 text-dark"><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                <path
                    d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
            </svg> Data Admin dan Petugas</h4>
    </div>
    {{-- end label --}}

    {{-- button --}}
    <div class="row">
        <div class="col-2 col-md-8">
            <a href="/user/create"><button class="btn btn-outline-secondary mt-2" type="submit"
                    style="border-radius:10px 10px 10px 10px"><i class="bi bi-plus-lg"></i> <span
                        class="d-md-inline d-lg-inline d-none">Tambah User</span></button></a>
        </div>
        {{-- end button --}}

        {{-- pencarian --}}
        <div class="col-10 col-md-4 mt-1 mb-1">
            <form action="{{ url()->current() }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control input" name="cari" placeholder="Cari nama petugas"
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
    </div>
    {{-- end pencarian --}}

    @if (session()->has('informasi'))
        <div class="alert alert-info alert-dismissible fade show rounded-pill mt-2" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-check2-circle"
                viewBox="0 0 16 16">
                <path
                    d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0z" />
                <path
                    d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0l7-7z" />
            </svg>
            {{ session('informasi') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    {{-- tabel --}}
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-secondary">
                <th class="text-center" width="50px">No</th>
                <th class="text-center">Nama</th>
                {{-- <th class="text-center">Email</th> --}}
                <th class="text-center">Telepon</th>
                <th class="text-center" width="150 px">Role</th>
                <th class="text-center" width="170 px">Aksi</th>
            </thead>
            @foreach ($user as $usernya)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $usernya->nama }}</td>
                    {{-- <td>{{ $usernya->email }}</td> --}}
                    <td>{{ $usernya->no_telepon }}</td>
                    <td class="text-center">{{ $usernya->role }}</td>
                    <td class="text-center">
                        
                    
                        {{-- button edit --}}
                        <a href="/user/{{ $usernya->id }}/edit" class="btn btn-outline-secondary" ><svg
                                xmlns="http://www.w3.org/2000/svg" width="15" height="20" fill="currentColor"
                                class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path
                                    d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                <path fill-rule="evenodd"
                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z" />
                            </svg></a>

                        <!-- button detail -->
                        <a href="/user/{{ $usernya->id }}" class="btn btn-primary"><svg xmlns="http://www.w3.org/2000/svg" width="15"
                                height="20" fill="currentColor" class="bi bi-list-ul" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                            </svg></a>

                        <!-- button delete -->
                        <form action="/user/{{ $usernya->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin akan menghapus data ini?')"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="15" height="20" fill="currentColor"
                                    class="bi bi-trash3" viewBox="0 0 16 16">
                                    <path
                                        d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z" />
                                </svg></button>
                        </form>
                 
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    {{-- end table --}}
@endsection
