<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>LPM Padaringan</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    {{-- <link href="/masyarakat/img/favicon.png" rel="icon">
  <link href="/masyarakat/img/apple-touch-icon.png" rel="apple-touch-icon"> --}}

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Amatic+SC:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="/masyarakat/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/masyarakat/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/masyarakat/vendor/aos/aos.css" rel="stylesheet">
    <link href="/masyarakat/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="/masyarakat/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="/masyarakat/css/main.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Yummy - v1.3.0
  * Template URL: https://bootstrapmade.com/yummy-bootstrap-restaurant-website-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center bg-dark">
        <div class="container d-flex align-items-center justify-content-between">

            <div class="col-2 col-md-8">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-white" width="30" height="30"
                    fill="currentColor" class="bi bi-megaphone-fill" viewBox="0 0 16 16">
                    <path
                        d="M13 2.5a1.5 1.5 0 0 1 3 0v11a1.5 1.5 0 0 1-3 0v-11zm-1 .724c-2.067.95-4.539 1.481-7 1.656v6.237a25.222 25.222 0 0 1 1.088.085c2.053.204 4.038.668 5.912 1.56V3.224zm-8 7.841V4.934c-.68.027-1.399.043-2.008.053A2.02 2.02 0 0 0 0 7v2c0 1.106.896 1.996 1.994 2.009a68.14 68.14 0 0 1 .496.008 64 64 0 0 1 1.51.048zm1.39 1.081c.285.021.569.047.85.078l.253 1.69a1 1 0 0 1-.983 1.187h-.548a1 1 0 0 1-.916-.599l-1.314-2.48a65.81 65.81 0 0 1 1.692.064c.327.017.65.037.966.06z" />
                </svg><span class="d-md-inline d-lg-inline d-none ms-2 fw-bolder text-white fs-5">LPM -
                    Padaringan</span>
            </div>

            <nav id="navbar" class="navbar bg-dark">
                <ul>
                    <li><a href="#hero" class="text-white">Beranda</a></li>
                    {{-- <a href="#hero" class="text-white btn btn-outline-danger"  style="padding: 7px 50px;">Daftar</a> --}}
                    <li><a href="#about" class="text-white">Tentang Kami</a></li>
                    <li><a href="#menu" class="text-white">Laporkan!</a></li>
                    {{-- <a href="" class="btn btn-outline-danger text-white">Login</a> --}}
                </ul>
            </nav><!-- .navbar -->

            <i class="mobile-nav-toggle mobile-nav-show bi bi-list text-white"></i>
            <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x text-white"></i>
        </div>

    </header><!-- End Header -->

    <main id="main">
        <!-- ======= Hero Section ======= -->
        <section id="hero" class="hero d-flex align-items-center" style="background-color: rgb(233, 233, 233)">
            <div class="container">
                <div class="row justify-content-between gy-5">
                    <div
                        class="col-lg-7 order-2 order-lg-1 d-flex flex-column justify-content-center align-items-center align-items-lg-start text-center text-lg-start">
                        <h2 data-aos="fade-up">layanan Pengaduan Masyarakat<br>Desa Padaringan</h2>
                        <p data-aos="fade-up" data-aos-delay="100">Laporkan keluhan anda untuk menjadikan bahan pertimbangan kami</p>
                        <div class="d-flex" data-aos="fade-up" data-aos-delay="200">
                            <a href="/loginaplikasi" class="btn btn-primary " style="width: 8rem">Login</a>
                            <a href="/daftar" class="btn btn-outline-primary ms-2"
                                style="width: 8rem">Daftar</a>
                        </div>
                    </div>
                    <div class="col-lg-5 order-1 order-lg-2 text-center text-lg-start">
                        <img src="/masyarakat/img/icon2.png" class="img-fluid" width="500 px" alt=""
                            data-aos="zoom-out" data-aos-delay="300">
                    </div>
                </div>
            </div>
        </section><!-- End Hero Section -->



        <!-- ======= About Section ======= -->
        <section id="about" class="about">
            <div class="container" data-aos="fade-up">

                <div class="section-header">
                    <h2>Tentang Kami</h2>
                    <p>Hak dan aturan<span>pengaduan</span></p>
                </div>

                <div class="row gy-4">
                    <div class="col-lg-5 text-center" data-aos="fade-up" data-aos-delay="150"> <img
                            src="/masyarakat/img/pengaduan.png" width="350px" alt="">
                    </div>
                    <div class="col-lg-7" data-aos="fade-up" data-aos-delay="300">
                        <div class="content ps-0">
                            <p class="fst-italic">
                                LPM Padaringan merupakan website layanan pengaduan untuk masyarakat khusus daerah desa Padaringan. Laporan yang anda kirim akan kami pertimbangkan bagaimana menyelesaikan masalah yang anda kirim. Berikut merupakan bagaimana kami memproses laporan pengaduan anda.
                            </p>
                            <ul>
                                <li><i class="bi bi-check2-all"></i>Laporan yang dikirim dapat dilihat pada profil pengguna</li>
                                <li><i class="bi bi-check2-all"></i> Laporan tersebut memiliki 3 status yaitu ditinjau, proses, dan selesai </li>
                                <li><i class="bi bi-check2-all"></i> Apabila status menjadi proses maka admin telah mempertimbangkan laporan tersebut </li>
                                <li><i class="bi bi-check2-all"></i> Anda dapat mengecek tanggapan admin apabila status tersebut telah selesai.</li>
                            </ul>

                            <div class="text-center">
                                <img src="/masyarakat/img/pengaduan1.jpg" width="300px" alt="">
                                {{-- <a href="https://www.youtube.com/watch?v=LXb3EKWsInQ" class="glightbox play-btn"></a> --}}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section><!-- End About Section -->

        <!-- ======= Menu Section ======= -->
        <section id="menu" class="menu" style="margin-top: -5rem">
            <div class="container" data-aos="fade-up">

                <div class="section-header">
                    <h2>Laporkan!</h2>
                    <p>Tulis <span>Pengaduan mu</span></p>
                </div>

                <div class="d-md-flex justify-content-center">
                    <div class="card shadow col-md-8 ">
                        {{-- input --}}
                        {{-- <form action="/beranda" method="POST">
                            @csrf --}}
                        <div class="mt-4 me-4 ms-4 mb-4">
                            <h6><label for="">Judul Pengaduan</label></h6>
                            <input type="text" class="form-control border-dark" name="judul_pengaduan"
                                autocomplete="off">
                        </div>

                        {{-- form group --}}
                        <div class="row me-3 ms-3 mb-4">
                            <div class="col-6">
                                <h6><label for="">Jenis Pengaduan</label></h6>
                                <select class="form-select border-dark" name="jenis">
                                    @foreach ($datajenis as $jenis)
                                        <option disabled selected hidden>- Jenis Pengaduan -</option>
                                        <option value="{{ $jenis->id }}">{{ $jenis->jenis_pengaduan }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-6">
                                <h6><label for="">Tanggal</label></h6>
                                <input type="date" class="form-control border-dark" name="tanggal"
                                    autocomplete="off">
                            </div>
                        </div>
                        {{-- end form group --}}

                        {{-- form group --}}

                        <div class="me-4 ms-4 mb-4">
                            <h6><label for="">Alamat</label></h6>
                            <textarea class="form-control border-dark" name="alamat" autocomplete="off"></textarea>
                            <small>*format alamat: Jl. Dsn. Rt/Rw. Desa.</small>
                        </div>

                        <div class="me-4 ms-4 mb-4">
                            <h6><label for="">Isi Pengaduan</label></h6>
                            <textarea class="form-control border-dark" rows="5" name="isi_laporan" autocomplete="off"></textarea>
                        </div>

                        {{-- <form action="/beranda" method="POST" enctype="multipart/form-data">
                                @csrf --}}
                        <div class="me-4 ms-4 mb-4">



                            <div class="">
                                <h6><label for="">Pilih Gambar:</label></h6>
                                {{-- <input type="hidden" name="id_pengaduan"> --}}
                                <input class="form-control input border-dark" type="file" name="foto"
                                    accept="image/*">
                            </div>

                        </div>
                        {{-- </form> --}}

                        {{-- card gambar --}}
                        {{-- <div class="d-md-flex justify-content-center">
                            <div class="card me-4 ms-4 col-6 col-md-4 d-md-flex justify-content-center">
                                <div class="badge bg-dark text-white position-absolute"
                                    style="top: 0.5rem; left: 0.5rem">Pratinjau
                                </div>
                                <img class="card-img-top" id="output"
                                    src="https://dummyimage.com/300x300/dee2e6/6c757d.jpg" alt=""
                                    style="border-radius: 12px 12px 12px 12px;">
                            </div>
                        </div> --}}


                        <div class=" me-4 ms-4 mb-4 text-center">
                            <button type="button" class="btn btn-primary rounded-4" style="padding: 7px 100px;" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">Kirim!</button>
                        </div>

                        {{-- </form> --}}
                    </div>
                </div>
            </div>

        </section><!-- End Menu Section -->

        <div class="modal fade" id="exampleModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger fw-bold">Informasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h6 class="text-center">Login aplikasi terlebih dahulu <br> untuk melakukan laporan!</h6>
                    </div>
                    <div class="modal-footer">

                        {{-- <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Login</button>
                        <button type="button" class="btn btn-primary">Daftar</button> --}}
                        <a href="/loginaplikasi" class="btn btn-primary form-control">Login</a>
                        <a href="/daftar" class="btn btn-outline-primary form-control">Daftar</a>
                    </div>
                </div>
            </div>
        </div>



    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">


        <div class="container ">
            <div class="row gy-3 justify-content-center">
                <div class="col-lg-3 col-md-6 d-flex">
                    <i class="bi bi-geo-alt icon"></i>
                    <div>
                        <h4>Alamat</h4>
                        <p>
                            Dsn. Sukaasih RT25 RW06 <br>
                            Desa Padaringan Kec.Purwadadi Kab.Ciamis<br>
                        </p>
                    </div>

                </div>

                <div class="col-lg-3 col-md-6 footer-links d-flex">
                    <i class="bi bi-telephone icon"></i>
                    <div>
                        <h4>Kontak Kami</h4>
                        <p>
                            <strong>Telepon:</strong> +1 5589 55488 55<br>
                            <strong>Email:</strong> padaringan@gmail.com<br>
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Ikuti Kami</h4>
                    <div class="social-links d-flex">
                        <a href="#" class="twitter"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="linkedin"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

            </div>
        </div>

        {{-- <div class="container">
            <div class="copyright">
                &copy; Copyright <strong><span>2023</span></strong>. Khikmal
            </div>
            <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/yummy-bootstrap-restaurant-website-template/ -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
            </div>
        </div> --}}

    </footer><!-- End Footer -->
    <!-- End Footer -->

    <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="/masyarakat/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/masyarakat/vendor/aos/aos.js"></script>
    <script src="/masyarakat/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="/masyarakat/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="/masyarakat/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="/masyarakat/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="/masyarakat/js/main.js"></script>

    <script>
        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
        };
    </script>

</body>

</html>
