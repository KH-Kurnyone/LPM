@extends('master.administrator.kerangka')
<title>LPM - Detail Pengaduan</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8 mb-3">
        <h3 class="h3 mt-2 text-dark"><a href="/kotakmasuk" class="bi bi-chevron-left text-secondary me-3"></a>Detail Pengaduan
        </h3>
    </div>



    {{-- 
    <div class="modal fade" id="exampleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger fw-bold">Informasi</h5>
                    
                </div>
                <div class="modal-body">
                    <h6 class="text-center">Status laporan akan diproses, lakukan perubahan?</h6>
                </div>
                <div class="modal-footer d-md-flex justify-content-center">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" style="padding: 7px 50px;">Batal</button>
                    <form action="/kotakmasuk/{{ $detailpengaduan->id }}" method="POST">
                        @method('PUT')
                        @csrf
                        
                        <button class="btn btn-primary" style="padding: 7px 30px;">Konfirmasi</button>
                    </form>    

                </div>
            </div>
        </div>
    </div> --}}

    <section class="section profile">
        <div class="row">
            <div class="col-lg-8 col-md-8">
                <div class="card card-border border-secondary shadow">

                    {{-- Detail Gambar Slide --}}
                    <div id="carouselExampleControls" class="carousel slide p-3" data-bs-ride="carousel">
                        <div class="carousel-inner" style="border-radius: 15px;">
                            @if ($gambar->count(0))
                                <div class="carousel-item active">
                                    <img src="/img-galeri/{{ $gambar[0]->gambar }}" class="d-block w-100" alt="...">
                                </div>
                            @endif
                            @foreach ($gambar->skip(1) as $multi)
                                <div class="carousel-item">
                                    <img src="/img-galeri/{{ $multi->gambar }}" class="d-block w-100" alt="...">
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <h3 class="text-center fw-bold" style="color: #2c384e">{{ $detailpengaduan->judul_pengaduan }}</h3>

                    <div class="border-bottom border-dark mt-3 ms-3 me-3 mb-4"></div>

                    <div class="ms-3">

                        <div class="row">
                            <div class="col-4 label fw-bold">Jenis Pengaduan</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">
                                {{ $detailpengaduan->kategori->jenis_pengaduan }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Tanggal Pengaduan</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailpengaduan->tanggal }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Alamat Pengaduan</div>
                            <div class="col-1">:</div>
                            <div class="col-7" style="margin-left: -2rem;">{{ $detailpengaduan->alamat }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Isi Pengaduan</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailpengaduan->isi_laporan }}</div>
                        </div>

                        <form action="/kotakmasuk/{{ $detailpengaduan->id }}" method="POST">
                            @method('PUT')
                            @csrf
                            <div class="row mt-2">
                                <div class="col-4 fw-bold mt-2">Status</div>
                                <div class="col-1 mt-2">:</div>

                                <div class="col-7" style="margin-left: -2rem;">
                                    <select name="status_pengaduan" id="status"
                                        class="form-select @error('status_pengaduan') is-invalid @enderror">
                                        <option disabled selected hidden>- Pilih status -</option>
                                        <option value="proses">Diproses</option>
                                    </select>
                                    {{-- @if (session()->has('error'))
                                        <span class="invalid-feedback">{{ session('error') }}</span>
                                    @endif --}}
                                </div>
                            </div>
                            <div class="text-center mb-4">
                                <a class="btn btn-outline-primary mt-4" style="padding: 7px 100px;" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Konfirmasi</a>
                            </div>

                            {{-- modal --}}
                            <div class="modal fade" id="exampleModal" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title text-danger fw-bold">Informasi</h5>

                                        </div>
                                        <div class="modal-body">
                                            <h6 class="text-center">Status laporan akan diproses, lakukan perubahan?</h6>
                                        </div>
                                        <div class="modal-footer d-md-flex justify-content-center">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                                aria-label="Close" style="padding: 7px 50px;">Batal</button>
                                            <button class="btn btn-primary" style="padding: 7px 30px;"
                                                type="submit">Konfirmasi</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4">
                <div class="card card-border border-secondary shadow">

                    <h5 class="p-3"><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20"
                            height="20" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                        </svg> Nama Pelapor</h5>
                    <div class="border-bottom border-dark mx-3"></div>

                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                        <img src="/gambar/profil1.jpg" alt="Profile" class="rounded-circle">
                        <h2>{{ $detailpengaduan->user->nama }}</h2>
                        <h3>{{ $detailpengaduan->user->email }}</h3>
                    </div>


                    <div class="border-bottom border-dark mx-3"></div>

                    <div class="ms-3 mb-3 mt-3">

                        <div class="row">
                            <div class="col-4 label">NIK</div>
                            <div class="col-1">:</div>
                            <div class="col-7" style="margin-left: -1rem;">{{ $detailpengaduan->user->nik }}</div>
                        </div>

                        <div class="row">
                            <div class="col-4 label">Level</div>
                            <div class="col-1">:</div>
                            <div class="col-7" style="margin-left: -1rem;">{{ $detailpengaduan->user->role }}</div>
                        </div>

                        <div class="row">
                            <div class="col-4 label">No.Tlp</div>
                            <div class="col-1">:</div>
                            <div class="col-7" style="margin-left: -1rem;">{{ $detailpengaduan->user->no_telepon }}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-4 label">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -1rem;">{{ $detailpengaduan->user->alamat }}</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
