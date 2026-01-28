<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>LPM - Profil Pengguna</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <!-- <link href="assets/img/favicon.png" rel="icon"> -->
    <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="/assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="/assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="/assets/css/style.css" rel="stylesheet">


</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex bg-dark align-items-center shadow">

        <div class="mx-3">
            <span class="mt-2 text-light fs-5"><a href="/beranda" class="bi bi-chevron-left me-3 text-light"></a>Profil
                Pengguna</span>
        </div>


        <nav class="header-nav ms-auto">
            <span class="d-none d-md-block pe-2 text-light fs-6 mx-3">Layanan Pengaduan Masyarakat</span>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->

    <div class="modal fade" id="exampleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger fw-bold">Informasi</h5>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button> --}}
                </div>
                <div class="modal-body">
                    <h6 class="text-center">Keluar dari aplikasi LPM - Padaringan?</h6>
                </div>
                <div class="modal-footer d-md-flex justify-content-center">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close"
                        style="padding: 7px 50px;">Batal</button>
                    <form action="/logout" method="POST">
                        @csrf
                        <button class="btn btn-primary" style="padding: 7px 30px;">Konfirmasi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <section class="section profile mx-3" style="margin-top: 100px;">
        @if (session()->has('informasi'))
            <div class="alert alert-info alert-dismissible fade show rounded-pill mt-2" role="alert">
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
        <div class="row">
            <div class="col-lg-4 col-md-4">
                <div class="card card-border border-secondary shadow" style="border-radius: 5px;">
                    <a href="" class="mx-4 my-4 text-danger" data-bs-toggle="modal"
                        data-bs-target="#exampleModal"><i class="bi bi-chevron-left">log out</i> </a>

                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center"
                        style="margin-top: -30px;">

                        {{-- @if (auth()->user()->foto > 1)
                            <img src="/img-galeri/{{ auth()->user()->foto }}" alt="Profile" class="rounded-circle"
                                style="min-height: 100px; object-fit:contain;">
                        @else --}}
                        <img src="/gambar/profil1.jpg" class="rounded-pill shadow-sm border mb-2" width="150"
                            alt="Profile">
                        {{-- @endif --}}
                        <h2>{{ auth()->user()->nama }}</h2>
                        <h3>NIK :{{ auth()->user()->nik }}</h3>
                    </div>

                    <div class="border border-dark ms-3 me-3 mb-4"></div>

                    <div class="ms-3 mb-3">
                        <div class="row">
                            <div class="col-3 label">User</div>
                            <div class="col-1">:</div>
                            <div class="col-8" style="margin-left: -1rem;">{{ auth()->user()->username }}</div>
                        </div>

                        <div class="row">
                            <div class="col-3 label">Gender</div>
                            <div class="col-1">:</div>
                            <div class="col-8" style="margin-left: -1rem;">{{ auth()->user()->jk }}</div>
                        </div>
                        {{-- 
                        <div class="row">
                            <div class="col-3 label">Level</div>
                            <div class="col-1">:</div>
                            <div class="col-8" style="margin-left: -1rem;"></div>
                        </div> --}}

                        {{-- <div class="row">
                            <div class="col-3 label">Email</div>
                            <div class="col-1">:</div>
                            <div class="col-8" style="margin-left: -1rem;"></div>
                        </div> --}}

                        <div class="row">
                            <div class="col-3 label">Telepon</div>
                            <div class="col-1">:</div>
                            <div class="col-8 " style="margin-left: -1rem;">{{ auth()->user()->no_telepon }}</div>
                        </div>

                        <div class="row">
                            <div class="col-3 label">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-8 " style="margin-left: -1rem;">{{ auth()->user()->alamat }}</div>
                        </div>
                    </div>

                </div>
            </div>


            <div class="col-md-8 col-lg-8">

                <div class="card card-border border-secondary shadow" style="border-radius: 5px;">
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#profile-overview">Riwayat</button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab"
                                    data-bs-target="#profile-edit">Edit</button>
                            </li>

                            <li class="nav-item mt-2 ms-3">
                                {{-- <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Ubah
                                    Password</button> --}}
                                <a href="/password" class="text-primary">Ubah Password</a>
                            </li>

                        </ul>
                        <div class="tab-content pt-2">

                            <div class="tab-pane fade show active profile-overview" id="profile-overview">

                                <div class="mt-3">

                                    {{-- tabel header --}}
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-secondary">
                                                <th class="text-center" width="50px">No</th>
                                                <th class="text-center">Judul</th>
                                                <th class="text-center">Jenis</th>
                                                <th class="text-center">Tanggal</th>
                                                <th class="text-center" width="100px">Status</th>
                                                <th class="text-center">Detail</th>
                                            </thead>
                                            @foreach ($riwayat as $data)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $data->judul_pengaduan }}</td>
                                                    <td>{{ $data->kategori->jenis_pengaduan }}</td>
                                                    <td class="text-center">{{ $data->tanggal }}</td>
                                                    <td class="text-center">
                                                        @if ($data->status_pengaduan == 'ditinjau')
                                                            <span
                                                                class="badge rounded-pill bg-primary">{{ $data->status_pengaduan }}</span>
                                                        @elseif ($data->status_pengaduan == 'proses')
                                                            <span
                                                                class="badge rounded-pill bg-warning">{{ $data->status_pengaduan }}</span>
                                                        @elseif ($data->status_pengaduan == 'selesai')
                                                            <span
                                                                class="badge rounded-pill bg-success">{{ $data->status_pengaduan }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <!-- button detail -->
                                                        @if ($data->status_pengaduan == 'ditinjau')
                                                            <a href="/profilpengguna/{{ $data->id }}/edit"
                                                                class="btn btn-primary"><svg
                                                                    xmlns="http://www.w3.org/2000/svg" width="15"
                                                                    height="20" fill="currentColor"
                                                                    class="bi bi-list-ul" viewBox="0 0 16 16">
                                                                    <path fill-rule="evenodd"
                                                                        d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                                                                </svg></a>
                                                        @elseif ($data->status_pengaduan == 'proses')
                                                            <a href="/profilpengguna/{{ $data->id }}/edit"
                                                                class="btn btn-primary"><svg
                                                                    xmlns="http://www.w3.org/2000/svg" width="15"
                                                                    height="20" fill="currentColor"
                                                                    class="bi bi-list-ul" viewBox="0 0 16 16">
                                                                    <path fill-rule="evenodd"
                                                                        d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                                                                </svg></a>
                                                        @elseif ($data->status_pengaduan == 'selesai')
                                                            <a href="/profilpengguna/{{ $data->id }}"
                                                                class="btn btn-primary"><svg
                                                                    xmlns="http://www.w3.org/2000/svg" width="15"
                                                                    height="20" fill="currentColor"
                                                                    class="bi bi-list-ul" viewBox="0 0 16 16">
                                                                    <path fill-rule="evenodd"
                                                                        d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                                                                </svg></a>
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </div>

                                </div>
                            </div>

                            <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                                <!-- Profile Edit Form -->

                                <form action="/profilpengguna/{{ auth()->user()->id }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row mb-3">
                                        <label for="fullName1" class="col-md-4 col-lg-3 col-form-label">NIK</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="nik" type="text"
                                                class="form-control @error('nik') is-invalid @enderror"
                                                value="{{ auth()->user()->nik }}" autocomplete="off" id="fullName1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Nama</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="nama" type="text"
                                                class="form-control @error('nama') is-invalid @enderror"
                                                value="{{ auth()->user()->nama }}" autocomplete="off"
                                                id="fullName">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Job"
                                            class="col-md-4 col-lg-3 col-form-label">Username</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="username" type="text"
                                                class="form-control @error('username') is-invalid @enderror"
                                                id="Job" value="{{ auth()->user()->username }}"
                                                autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Country" class="col-md-4 col-lg-3 col-form-label">Telepon</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="no_telepon" type="text"
                                                class="form-control @error('no_telepon') is-invalid @enderror"
                                                id="Country" value="{{ auth()->user()->no_telepon }}"
                                                autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="Country" class="col-md-4 col-lg-3 col-form-label">Alamat</label>
                                        <div class="col-md-8 col-lg-9">
                                            <textarea name="alamat" type="text" class="form-control @error('alamat') is-invalid @enderror" id="Country"
                                                autocomplete="off">{{ auth()->user()->alamat }}</textarea>
                                        </div>
                                    </div>

                                    {{-- <div class="row mb-3">
                                        <label for="Country" class="col-md-4 col-lg-3 col-form-label">Gambar</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input type="hidden" name="picture" value="{{ auth()->user()->foto }}">
                                            <input name="foto" type="file" class="form-control" id="Country"
                                                accept="image/*" onchange="loadFile(event)">
                                        </div>
                                    </div> --}}

                                    {{-- <div class="d-md-flex justify-content-center">
                                        <div class="card me-4 ms-4">
                                            <div class="badge bg-dark text-white position-absolute"
                                                style="top: 0.5rem; left: 0.5rem">Pratinjau</div>
                                            <img class="card-img-top" id="Country"
                                                src="/img-galeri/{{ auth()->user()->foto }}" alt=""
                                                style="border-radius: 12px 12px 12px 12px;">
                                        </div>
                                    </div> --}}

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form><!-- End Profile Edit Form -->

                            </div>


                            {{-- <div class="tab-pane fade pt-3" id="profile-change-password">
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
                                </form>

                            </div> --}}

                        </div><!-- End Bordered Tabs -->

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Vendor JS Files -->
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/quill/quill.min.js"></script>
    <script src="/assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="/assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="/assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="/assets/js/main.js"></script>

</body>

</html>
