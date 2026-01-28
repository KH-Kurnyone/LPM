@extends('master.administrator.kerangka')
<title>LPM - Memberi Tanggapan</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8 mb-3">
        <h3 class="h3 mt-2 text-dark"><a href="/tanggapan" class="bi bi-chevron-left text-secondary me-3"></a>Tanggapan
        </h3>
    </div>

    <section class="section profile">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="card card-border border-secondary shadow">

                    <div class="mx-4 mt-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-person-fill" viewBox="0 0 16 16">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                        </svg><span class="fw-bold"> {{ $detailpengaduan->user->nama }}</span>
                    </div>

                    <div class="border-bottom border-dark mt-3 ms-3 me-3 mb-2"></div>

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

                    <h4 class="text-center fw-bold" style="color: #2c384e">{{ $detailpengaduan->judul_pengaduan }}</h4>

                    <div class="border-bottom border-dark mt-3 ms-3 me-3 mb-4"></div>

                    <div class="ms-3">

                        <div class="row">
                            <div class="col-4 label fw-bold">Jenis</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">
                                {{ $detailpengaduan->kategori->jenis_pengaduan }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Tanggal</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailpengaduan->tanggal }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-7" style="margin-left: -2rem;">{{ $detailpengaduan->alamat }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Isi Pengaduan</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailpengaduan->isi_laporan }}</div>
                        </div>

                        <div class="row mt-2 mb-4">
                            <div class="col-4 label fw-bold">Status</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailpengaduan->status_pengaduan }}</div>
                        </div>

                        
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="card card-border border-secondary shadow">

                    <div class="mx-4 mt-3">
                        <svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            fill="currentColor" class="bi bi-chat-dots-fill" viewBox="0 0 16 16">
                            <path
                                d="M16 8c0 3.866-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7zM5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                        </svg><span class="fw-bold"> Tanggapan</span>
                    </div>

                    <div class="border-bottom border-dark mt-3 ms-3 me-3 mb-4"></div>

                    <form action="/tanggapan" method="POST">
                        @csrf
                        <div class="ms-3 me-3 mb-3">
                            
                            {{-- isi id_user --}}
                            <input type="hidden" name="id_user" value="{{ auth()->user()->id }}">

                            {{-- isi id_pengaduan --}}
                            <input type="hidden" name="id_pengaduan" value="{{ $detailpengaduan->id }}">
                        
                            {{-- ubah status selesai --}}
                            <input type="hidden" value="{{ $idpengaduan }}" name="updatestatus">

                            <div class="mt-1">
                                <h6><label for="">Isi Tanggapan</label></h6>
                                <textarea class="form-control @error('isi_tanggapan') is-invalid @enderror" rows="5" name="isi_tanggapan" autocomplete="off"></textarea>
                            </div>

                            <div class="text-center mb-4">
                                <button class="btn btn-outline-primary mt-4"
                                    style="padding: 7px 100px;">Konfirmasi</button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection
