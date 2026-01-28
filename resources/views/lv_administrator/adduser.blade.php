@extends('master.administrator.kerangka')
<title>LPM - Tambah User</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8">
        <h3 class="h3 mt-2 text-dark"><a href="/user" class="bi bi-chevron-left text-secondary me-3"></a>Tambah User</h3>
    </div>


    {{-- card body --}}
    <div class="card card-border border-dark col-md-7">
        <form action="/user" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- input --}}

            <div class="mt-4 me-4 ms-4 mb-4">
                <h6><label for="">Nama</label></h6>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" autocomplete="off" required>
            </div>

            <div class="mt-4 me-4 ms-4 mb-4">
                <h6><label for="">Jenis Kelamin</label></h6>
                <select class="form-select @error('jk') is-invalid @enderror" name="jk" required>
                    <option disabled selected hidden>- Jenis Kelamin -</option>
                    <option value="Laki-Laki">Laki - Laki</option>
                    <option value="perempuan">Perempuan</option>
                </select>
            </div>

            {{-- form group --}}
            <div class="row me-3 ms-3 mb-4">
                <div class="col-6">
                    <h6><label for="">Username</label></h6>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" autocomplete="off" required>
                </div>
                <div class="col-6">
                    <h6><label for="">Password</label></h6>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="off" required>
                </div>
            </div>
            {{-- end form group --}}

            {{-- form group --}}
            <div class="row me-3 ms-3 mb-4">
                <div class="col-6">
                    <h6><label for="">No. Telepon</label></h6>
                    <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" name="no_telepon" autocomplete="off" required>
                </div>
                <div class="col-6">
                    <h6><label for="">Role</label></h6>
                    <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                        <option disabled selected hidden>- Level User -</option>
                        <option value="administrator">Administrator</option>
                        <option value="petugas">Petugas</option>
                    </select>
                </div>
            </div>
            {{-- end form group --}}

            <div class="mt-4 me-4 ms-4 mb-4">
                <h6><label for="">Alamat</label></h6>
                <textarea type="text" class="form-control @error('alamat') is-invalid @enderror" name="alamat" autocomplete="off" required></textarea>
            </div>

            <div class="me-4 ms-4 mb-4">
                <h6><label for="">Pilih Gambar:</label></h6>
                <input class="form-control input @error('foto') is-invalid @enderror" type="file" name="foto" accept="image/*" onchange="loadFile(event)" required>
            </div>

            {{-- card gambar --}}
            <div class="d-md-flex justify-content-center">
                <div class="card me-4 ms-4 col-6 col-md-4 d-md-flex justify-content-center">
                    <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; left: 0.5rem">Pratinjau</div>
                    <img class="card-img-top" id="output" src="https://dummyimage.com/300x300/dee2e6/6c757d.jpg"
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