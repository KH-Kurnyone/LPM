@extends('master.administrator.kerangka')
<title>LPM - Ubah Password</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8">
        <h3 class="h3 mt-2 text-dark"><a href="/profil" class="bi bi-chevron-left text-secondary me-3"></a>Ubah Password</h3>
    </div>

    <section class="section profile">
        <div class="row">
            <div class="col-md-6 col-lg-6">
                <div class="card border-dark">
                    <div class="mx-3 my-3">



                        <form action="/ubahpassword/{{ auth()->user()->id }}" method="POST">
                            @csrf
                            @method('PUT')


                            @if (session()->has('informasi'))
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 mt-2" role="alert">

                                    {{ session('informasi') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="close"></button>
                                </div>
                            @endif

                            <div class="row mb-3">
                                <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Password
                                    Lama</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="hidden" name="password" value="{{ auth()->user()->password }}">
                                    <input name="passwordlama" type="password" class="form-control @error('passwordlama') is-invalid @enderror" id="passwordlama">
                                    @error('passwordlama')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">Password
                                    Baru</label>
                                <div class="col-md-8 col-lg-9">
                                    <input name="passwordbaru" type="password" class="form-control @error('passwordbaru') is-invalid @enderror" id="passwordbaru">
                                    @error('passwordbaru')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Ulangi
                                    Password</label>
                                <div class="col-md-8 col-lg-9">
                                    <input name="ulangipassword" type="password" class="form-control @error('ulangipassword') is-invalid @enderror" id="ulangipassword">
                                    @error('ulangipassword')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Ubah Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- <div class="col-lg-5 col-md-5">
            <div class="card card-border border-secondary shadow">
                <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                    <img src="/img-galeri/{{ auth()->user()->foto }}" alt="Profile" class="rounded-circle"
                        style="max-height: 150px; object-fit:contain;">


                    <h2>{{ auth()->user()->nama }}</h2>
                    <h3>{{ auth()->user()->role }}</h3>
                </div>

                <div class="border-bottom border-dark ms-3 me-3 mb-4"></div>

                <div class="ms-3 mb-3">
                    <div class="row">
                        <div class="col-3 label">Nama</div>
                        <div class="col-1">:</div>
                        <div class="col-8" style="margin-left: -1rem;"></div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">Level</div>
                        <div class="col-1">:</div>
                        <div class="col-8" style="margin-left: -1rem;"></div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">Email</div>
                        <div class="col-1">:</div>
                        <div class="col-8" style="margin-left: -1rem;"></div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">Telepon</div>
                        <div class="col-1">:</div>
                        <div class="col-8 " style="margin-left: -1rem;"></div>
                    </div>

                    <div class="row">
                        <div class="col-3 label">Alamat</div>
                        <div class="col-1">:</div>
                        <div class="col-8 " style="margin-left: -1rem;"></div>
                    </div>
                </div>

            </div>
        </div> --}}
        </div>
    </section>
@endsection
