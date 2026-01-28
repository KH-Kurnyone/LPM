<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Dashboard Administrator LPM</title>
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
    <style>
        .a-menukiri:hover {
            background-color: #dddfdd;
            border-radius: 15px;
        }
    </style>


</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex bg-dark align-items-center shadow">

        <div class="d-flex align-items-center justify-content-between">
            <a href="index.html" class="logo ps-md-3 d-flex align-items-center">
                <!-- <img src="/assets/img/logo.png" alt=""> -->
                <span class="d-none d-lg-block text-light">LPM - Padaringan</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->


        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                <li class="nav-item d-block d-lg-none">
                    <a class="nav-link nav-icon" href="">
                        <span class="small-title">{{ auth()->user()->role }}</span>
                    </a>
                </li><!-- End Search Icon-->

                <li class="nav-item dropdown pe-3">

                    <a class="nav-link nav-profile d-flex align-items-center pe-md-3 pe-lg-3" href="#"
                        data-bs-toggle="dropdown">
                        <svg class="text-light" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                        </svg>
                        <span class="d-none d-md-block pe-2 text-light fs-6 ms-2">{{ auth()->user()->role }}</span>
                        {{-- <img src="/gambar/profil.jpg" alt="Profile" class="rounded-circle"> --}}
                    </a><!-- End Profile Image Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li class="dropdown-header">
                            <h6>{{ auth()->user()->nama }}</h6>
                            <span>{{ auth()->user()->role }}</span>
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="/profil">
                                <i class="bi bi-person"></i>
                                <span>Profil</span>
                            </a>
                        </li>


                        <li class="mb-2">
                            <a class="dropdown-item d-flex align-items-center text-danger" href="#"
                                data-bs-toggle="modal" data-bs-target="#disablebackdrop">
                                <i class="bi bi-chevron-left"></i>
                                <span>Log Out</span>
                            </a>
                        </li>


                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->

            </ul>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar shadow">
        @include('partials.administrator.menukiriadmin')
    </aside><!-- End Sidebar-->

    <main id="main" class="main">

        <!-- Modal -->
        <div class="modal modal-sm fade py-5" id="disablebackdrop" tabindex="-1" data-bs-backdrop="false">
            <div class="modal-dialog">
                <div class="modal-content rounded-4 shadow">
                    <div class="modal-header border-bottom-0">
                        <h1 class="modal-title fs-5">Konfirmasi</h1>
                        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                    </div>
                    <div class="modal-body py-0 mb-1">
                        Keluar dari Aplikasi LPM-Padaringan?
                    </div>
                    <div class="modal-footer flex-column border-top-0">
                        <form action="/logoutadmin" method="POST">
                            @csrf
                            <button class="w-100 mx-0 btn btn-danger" style="padding: 7px 88px;">Ya, Keluar</button>
                        </form>
                        <form>
                            <button type="button" class="btn btn-outline-secondary w-100 mx-0" data-bs-dismiss="modal"
                                style="padding: 7px 108px;">Batal</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Disabled Backdrop Modal-->

        {{-- <div class="modal fade" id="exampleModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger fw-bold">Informasi</h5>
                  
                    </div>
                    <div class="modal-body">
                        <h6 class="text-center">Keluar dari aplikasi LPM - Padaringan?</h6>
                    </div>
                    <div class="modal-footer d-md-flex justify-content-center">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close" style="padding: 7px 50px;">Batal</button>
                        <form action="/logoutadmin" method="POST">
                            @csrf
                            <button class="btn btn-primary" style="padding: 7px 30px;">Konfirmasi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}


        @yield('container')
    </main><!-- End #main -->


    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/quill/quill.min.js"></script>
    <script src="/assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="/assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="/assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="/assets/js/main.js"></script>

    <script>
        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
        };
    </script>

</body>

</html>
