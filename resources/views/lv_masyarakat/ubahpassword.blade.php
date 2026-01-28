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
            <span class="mt-2 text-light fs-5"><a href="/profilpengguna" class="bi bi-chevron-left me-3 text-light"></a>Ubah Password</span>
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

    <div class="mx-3 d-md-flex justify-content-center" style="margin-top: 100px;">
        <div class="row">
            <div class="col-1"></div>
            <div class="col-lg-4 col-md-4">
                <div class="card card-border border-secondary shadow" style="border-radius: 5px;">

                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                            <img src="/gambar/profil1.jpg" class="rounded-pill shadow-sm border mb-2" width="150"
                                alt="Profile">
                        <h2>{{ auth()->user()->nama }}</h2>
                        <h3>{{ auth()->user()->email }}</h3>
                    </div>

                    <div class="border-bottom border-dark ms-3 me-3 mb-4"></div>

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

            <div class="col-md-6 col-lg-6">
                <div class="card border-dark" style="border-radius: 5px;">
                    <div class="mx-3 my-3">

                        <form action="/password/{{ auth()->user()->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            @if (session()->has('informasi'))
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 mt-2" role="alert">

                                    {{ session('informasi') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="close"></button>
                                </div>
                            @endif

                            @if (session()->has('info'))
                            <div class="alert alert-info alert-dismissible fade show rounded-3 mt-2" role="alert">

                                {{ session('info') }}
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

           
        </div>
    </div>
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
