@extends('master.administrator.kerangka')
<title>LPM - Edit User</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8">
        <h3 class="h3 mt-2 text-dark"><a href="/user" class="bi bi-chevron-left text-secondary me-3"></a>Edit User</h3>
    </div>


    {{-- card body --}}
    <div class="card card-border border-dark col-md-7">
        <form action="/user/{{ $edituser->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            {{-- input --}}

            <div class="mt-4 me-4 ms-4 mb-4">
                <h6><label for="">Nama</label></h6>
                <input type="text" class="form-control border-dark" name="nama" autocomplete="off"
                    value="{{ $edituser->nama }}">
            </div>

            <div class="mt-4 me-4 ms-4 mb-4">
                <h6><label for="">Jenis Kelamin</label></h6>
                <select class="form-select border-dark" name="jk">
                    <option disabled selected hidden>- Jenis Kelamin -</option>
                    <option value="Laki-Laki" {{ $edituser->jk == 'Laki-Laki' ? 'selected' : '' }}>
                        Laki-Laki</option>
                    <option value="Perempuan" {{ $edituser->jk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="me-4 ms-4 mb-4">
                <h6><label for="">Username</label></h6>
                <input type="text" class="form-control border-dark" name="username" autocomplete="off"
                    value="{{ $edituser->username }}">
            </div>

            {{-- form group --}}
            <div class="row me-3 ms-3 mb-4">
                <div class="col-6">
                    <h6><label for="">No. Telepon</label></h6>
                    <input type="text" class="form-control border-dark" name="no_telepon" autocomplete="off"
                        value="{{ $edituser->no_telepon }}">
                </div>
                <div class="col-6">
                    <h6><label for="">Role</label></h6>
                    <select class="form-select border-dark" name="role">
                        <option disabled selected hidden>- Level User -</option>
                        <option value="administrator" {{ $edituser->role == 'administrator' ? 'selected' : '' }}>
                            Administrator</option>
                        <option value="petugas" {{ $edituser->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    </select>
                </div>
            </div>
            {{-- end form group --}}

            <div class="mt-4 me-4 ms-4 mb-4">
                <h6><label for="">Alamat</label></h6>
                <textarea type="text" class="form-control border-dark" name="alamat" autocomplete="off" required>{{ $edituser->alamat }}</textarea>
            </div>

            <div class="me-4 ms-4 mb-4">
                <h6><label for="">Pilih Gambar:</label></h6>
                <input type="hidden" name="picture" value="{{ $edituser->foto }}">
                <input class="form-control input border-dark" type="file" id="foto" name="foto" accept="image/*"
                    onchange="loadFile(event)">
            </div>

            {{-- card gambar --}}
            <div class="d-lg-flex justify-content-center">
                <div class="card me-4 ms-4 col-6 col-md-4">
                    <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; left: 0.5rem">Pratinjau
                    </div>
                    <img class="card-img-top" id="output" src="/img-galeri/{{ $edituser->foto }}"
                        alt="" style="border-radius: 12px 12px 12px 12px;">
                </div>
            </div>
            {{-- end card gambar --}}
            {{-- button --}}
            <div class="me-4 ms-4 mb-4">
                <button class="btn btn-primary form-control">Simpan</button>
            </div>
        </form>
    </div>
    {{-- end card --}}
@endsection
