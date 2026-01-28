@extends('master.administrator.kerangka')
<title>LPM - Detail Masyarakat</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8 mb-3">
        <h3 class="h3 mt-2 text-dark"><a href="/datamasyarakat" class="bi bi-chevron-left text-secondary me-3"></a>Detail
            Masyarakat</h3>
    </div>

    <section class="section profile">
        <div class="row">
            <div class="col-lg-5 col-md-5">
                <div class="card card-border border-secondary shadow">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                        <img src="/gambar/profil1.jpg" alt="Profile" class="rounded-circle"
                            style="min-height: 100px; object-fit:contain;">


                        <h2>{{ $detailmasyarakat->nama }}</h2>
                        <h3>{{ $detailmasyarakat->role }}</h3>
                    </div>

                    <div class="border-bottom border-dark ms-3 me-3 mb-4"></div>

                    <div class="ms-3 mb-3">
                        <div class="row">
                            <div class="col-3 label">Nama</div>
                            <div class="col-1">:</div>
                            <div class="col-8" style="margin-left: -1rem;">{{ $detailmasyarakat->nama }}</div>
                        </div>

                        <div class="row">
                            <div class="col-3 label">Gender</div>
                            <div class="col-1">:</div>
                            <div class="col-8" style="margin-left: -1rem;">{{ $detailmasyarakat->jk }}</div>
                        </div>

                        <div class="row">
                            <div class="col-3 label">User</div>
                            <div class="col-1">:</div>
                            <div class="col-8" style="margin-left: -1rem;">{{ $detailmasyarakat->username }}</div>
                        </div>

                        <div class="row">
                            <div class="col-3 label">Telepon</div>
                            <div class="col-1">:</div>
                            <div class="col-8 " style="margin-left: -1rem;">{{ $detailmasyarakat->no_telepon }}</div>
                        </div>

                        <div class="row">
                            <div class="col-3 label">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-8 " style="margin-left: -1rem;">{{ $detailmasyarakat->alamat }}</div>
                        </div>
                    </div>

                </div>
            </div>


            <div class="col-md-7 col-lg-7">
                <div class="card border-secondary">
                    <h5 class="mx-3 my-3">Riwayat Laporan</h5>
                    <div class="border-bottom border-dark ms-3 me-3 mb-4"></div>

                    <div class="table-responsive mx-3">
                        <table class="table table-bordered">
                            <thead class="table-secondary">
                                <th class="text-center" width="50px">No</th>
                                <th class="text-center">Judul</th>
                                <th class="text-center">Jenis</th>
                                <th class="text-center">Tanggal</th>
                            </thead>
                            @foreach ($riwayatpengaduan as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->judul_pengaduan }}</td>
                                <td>{{ $data->kategori->jenis_pengaduan }}</td>
                                <td>{{ $data->tanggal }}</td>
                            </tr>
                                
                            @endforeach
                        </table>

                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
