@extends('master.administrator.kerangka')
<title>LPM - Tambah Jenis</title>
@section('container')
{{-- label --}}
<div class="col-md-8">
    <h3 class="h3 mt-2 text-dark mb-3"><a href="/jenispengaduan" class="bi bi-chevron-left text-secondary me-3"></a>Tambah Jenis</h3>
</div>

<div class="card card-border border-dark col-md-5">
    <form action="/jenispengaduan" method="POST">
        @csrf
        <div class="mt-4 me-4 ms-4 mb-4">
            <h6><label for="">Nama Jenis Pengaduan</label></h6>
            <input type="text" class="form-control border-dark" name="jenis" autocomplete="off" required>
        </div>
        <div class="me-4 ms-4 mb-4 d-md-flex justify-content-end">
            <button class="btn btn-primary ">Simpan</button>
        </div>
    </form>
</div>        

@endsection