<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>LPM - Detail Pengaduan</title>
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
            <span class="mt-2 text-light fs-5"><a href="/profilpengguna" class="bi bi-chevron-left me-3 text-light"></a>Detail Pengaduan</span>
        </div>
    </header><!-- End Header -->

    <section class="section profile mx-3" style="margin-top: 100px;">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="card card-border border-secondary shadow" >

                    <div class="mx-4 mt-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-person-fill" viewBox="0 0 16 16">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                        </svg><span class="fw-bold">{{ $detailtanggapan->user->nama }}</span>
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

                    <h4 class="text-center fw-bold" style="color: #2c384e">{{ $detailtanggapan->judul_pengaduan }}</h4>

                    <div class="border-bottom border-dark mt-3 ms-3 me-3 mb-4"></div>

                    <div class="ms-3">

                        <div class="row">
                            <div class="col-4 label fw-bold">Jenis</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">
                                {{ $detailtanggapan->kategori->jenis_pengaduan }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Tanggal</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailtanggapan->tanggal }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Alamat</div>
                            <div class="col-1">:</div>
                            <div class="col-7" style="margin-left: -2rem;">{{ $detailtanggapan->alamat }}</div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-4 label fw-bold">Isi Pengaduan</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailtanggapan->isi_laporan }}</div>
                        </div>

                        <div class="row mt-2 mb-4">
                            <div class="col-4 label fw-bold">Status</div>
                            <div class="col-1">:</div>
                            <div class="col-7 " style="margin-left: -2rem;">{{ $detailtanggapan->status_pengaduan }}</div>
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
                        </svg><span class="fw-bold"> Tanggapan </span>
                    </div>

                    <div class="border-bottom border-dark mt-3 ms-3 me-3 mb-4"></div>

                    {{-- <form action="/tanggapan" method="POST">
                        @csrf --}}
                        <div class="ms-3 me-3 mb-3">
                            
                            {{-- <input type="hidden" value="{{ $idpengaduan }}" name="updatestatus"> --}}
                           
                            <div class="">
                                <h6 class="fw-bold" style="color: #2c384e"><label for="">Tanggal Ditanggapi</label></h6>
                                <p>{{ $lihattanggapan->created_at }}</p>
                            </div>

                            <div class="mt-3">
                                <h6 class="fw-bold" style="color: #2c384e"><label for="">Isi Tanggapan</label></h6>
                                <p>{{ $lihattanggapan->isi_tanggapan }}</p>
                            </div>

                        </div>
                    {{-- </form> --}}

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
