@extends('master.administrator.kerangka')
<title>LPM - Profil</title>
@section('container')
    <div class="row">
        <div class="col-md-10">
            <h3 class="h3 mt-2 text-dark mb-4">
                <svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                    class="bi bi-person-fill" viewBox="0 0 16 16">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                </svg> Profil
            </h3>
        </div>

        {{-- button --}}
        {{-- <div class="col-md-2">
            <a href="/user/create"><button class="btn btn-outline-danger ms-5 mt-1" type="submit"
                    style="border-radius:5px 5px 5px 5px"><span class="">Log Out</span></button></a>
        </div> --}}
    </div>
    {{-- end button --}}
    @if (session()->has('informasi'))
        <div class="alert alert-info alert-dismissible fade show mt-2 rounded-pill" role="alert">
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

    <section class="section profile">
        <div class="row">
            <div class="col-xl-4">

                <div class="card card-border border-secondary shadow">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                        {{-- @if (auth()->user()->foto > 1) --}}
                            <img src="/img-galeri/{{ auth()->user()->foto }}" alt="Profile" class="rounded-circle">
                        {{-- @else
                            <img src="/gambar/profil1.jpg" class="rounded-pill shadow-sm border mb-2" width="100"
                                alt="Profile">
                        @endif --}}
                        <h2>{{ auth()->user()->nama }}</h2>
                        <h3>{{ auth()->user()->role }}</h3>
                    </div>
                </div>

            </div>

            <div class="col-xl-7">

                <div class="card card-border border-secondary shadow">
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#profile-overview">Detail</button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit</button>
                            </li>

                            <li class="nav-item mt-2 ms-3">
                                {{-- <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Ubah
                                    Password</button> --}}
                                <a href="/ubahpassword" class="">Ubah Password</a>
                            </li>

                        </ul>
                        <div class="tab-content pt-2">

                            <div class="tab-pane fade show active profile-overview" id="profile-overview">

                                <h5 class="card-title">Detail Profil</h5>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label ">Nama</div>
                                    <div class="col-lg-9 col-md-8">{{ auth()->user()->nama }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Level</div>
                                    <div class="col-lg-9 col-md-8">{{ auth()->user()->role }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Username</div>
                                    <div class="col-lg-9 col-md-8">{{ auth()->user()->username }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Telepon</div>
                                    <div class="col-lg-9 col-md-8">{{ auth()->user()->no_telepon }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Alamat</div>
                                    <div class="col-lg-9 col-md-8">{{ auth()->user()->alamat }}</div>
                                </div>


                            </div>

                            <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                                <!-- Profile Edit Form -->

                                <form action="/profil/{{ auth()->user()->id }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row mb-3">
                                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Nama</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="nama" type="text" class="form-control"
                                                value="{{ auth()->user()->nama }}" autocomplete="off" required>
                                        </div>
                                    </div>

                                    {{-- <div class="row mb-3">
                                        <label for="company" class="col-md-4 col-lg-3 col-form-label">Level</label>
                                        <div class="col-md-8 col-lg-9">
                                            <select name="role" type="text" class="form-control form-select disabled" id="company"
                                                value=""></select>
                                        </div>
                                    </div> --}}

                                    <div class="row mb-3">
                                        <label for="Job" class="col-md-4 col-lg-3 col-form-label">Username</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="username" type="text" class="form-control" id="Job"
                                                value="{{ auth()->user()->username }}" autocomplete="off" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Country" class="col-md-4 col-lg-3 col-form-label">Telepon</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="no_telepon" type="text" class="form-control" id="Country"
                                                value="{{ auth()->user()->no_telepon }}" autocomplete="off" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Country" class="col-md-4 col-lg-3 col-form-label">Alamat</label>
                                        <div class="col-md-8 col-lg-9">
                                            <textarea name="alamat" type="text" class="form-control" id="Country" autocomplete="off" required>{{ auth()->user()->alamat }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Country" class="col-md-4 col-lg-3 col-form-label">Gambar</label>
                                        <div class="col-md-8 col-lg-9">
                                            {{-- <input type="text" name="picture" value="{{ $edituser->foto }}"> --}}
                                            <input name="foto" type="file" class="form-control" id="Country"
                                                accept="image/*" onchange="loadFile(event)">
                                        </div>
                                    </div>

                                    <div class="d-md-flex justify-content-center">
                                        <div class="card me-4 ms-4">
                                            <div class="badge bg-dark text-white position-absolute"
                                                style="top: 0.5rem; left: 0.5rem">Pratinjau</div>
                                            <img class="card-img-top" id="output"
                                                src="/img-galeri/{{ auth()->user()->foto }}" alt=""
                                                style="border-radius: 12px 12px 12px 12px;">
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form><!-- End Profile Edit Form -->

                            </div>


                            <div class="tab-pane fade pt-3" id="profile-change-password">
                                <!-- Change Password Form -->
                                <form>

                                    @if (session()->has('informasi'))
                                        <div class="alert alert-info alert-dismissible fade show rounded-pill mt-2"
                                            role="alert">

                                            {{ session('informasi') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="close"></button>
                                        </div>
                                    @endif

                                    <div class="row mb-3">
                                        <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Password
                                            Lama</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="passwordlama" type="password" class="form-control"
                                                id="currentPassword">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">Password
                                            Baru</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="passwordbaru" type="password" class="form-control"
                                                id="newPassword">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Ulangi
                                            Password</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="ulangipassword" type="password" class="form-control"
                                                id="renewPassword">
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Ubah Password</button>
                                    </div>
                                </form><!-- End Change Password Form -->

                            </div>

                        </div><!-- End Bordered Tabs -->

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
