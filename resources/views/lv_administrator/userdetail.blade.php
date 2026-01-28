@extends('master.administrator.kerangka')
<title>LPM - Detail User</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8 mb-3">
        <h3 class="h3 mt-2 text-dark"><a href="/user" class="bi bi-chevron-left text-secondary me-3"></a>Detail User</h3>
    </div>

    <section class="section profile">
        <div class="col-lg-5 col-md-5">
            <div class="card card-border border-secondary shadow">
                <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                    <img src="/img-galeri/{{ $detailuser->foto }}" alt="Profile" class="rounded-circle" style="min-height: 100px; object-fit:contain;">
                    <h2>{{ $detailuser->nama }}</h2>
                    {{-- <h3>{{ $detailuser->role }}</h3> --}}
                </div>

                <div class="border-bottom border-dark ms-3 me-3 mb-4"></div>

                <div class="ms-3 mb-3">
                    {{-- <div class="row">
                        <div class="col-3 label">Nama</div>
                        <div class="col-1">:</div>
                        <div class="col-8" style="margin-left: -1rem;">{{ $detailuser->nama }}</div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">Level</div>
                        <div class="col-1">:</div>
                        <div class="col-8" style="margin-left: -1rem;">{{ $detailuser->role }}</div>
                    </div> --}}

                    <div class="row">
                        <div class="col-3 label">Gender</div>
                        <div class="col-1">:</div>
                        <div class="col-8" style="margin-left: -1rem;">{{ $detailuser->jk }}</div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">User</div>
                        <div class="col-1">:</div>
                        <div class="col-8" style="margin-left: -1rem;">{{ $detailuser->username }}</div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">Telepon</div>
                        <div class="col-1">:</div>
                        <div class="col-8 " style="margin-left: -1rem;">{{ $detailuser->no_telepon }}</div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">Alamat</div>
                        <div class="col-1">:</div>
                        <div class="col-8 " style="margin-left: -1rem;">{{ $detailuser->alamat }}</div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
