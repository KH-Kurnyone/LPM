<!doctype html>
<html lang="en">

<head>
    <title>Login Administrator</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link
        href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    {{-- <link rel="stylesheet" href="/css/bootstrap.min.css"> --}}
    <link rel="stylesheet" href="/login/css/style.css">


</head>

<body style="font-family: Mulish">
    {{-- @if (session()->has('loginerror'))
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger fw-bold">Informasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-center">Login aplikasi terlebih dahulu <br> untuk melakukan laporan!</h6>
                </div>
                <div class="modal-footer">
                    <a href="/loginaplikasi" class="btn btn-primary form-control">Login</a>
                    <a href="/daftar" class="btn btn-outline-primary form-control">Daftar</a>
                </div>
            </div>
        </div>
    @endif --}}
    <section class="p-3 mt-4">


        <div class="container">
            {{-- <div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
					<h2 class="heading-section">Login #04</h2>
				</div>
			</div> --}}
            <div class="row justify-content-center">
                <div class="col-md-12 col-lg-8">
                    <div class="wrap d-md-flex shadow">
                        <div class="img" style="background-image: url(login/images/bglogin2.JPG);">
                        </div>
                        <div class="login-wrap p-4 p-md-5">
                            <div class="text-center">
                                <h3 class="">Login Admin/Petugas</h3>
                                <p class="mb-3">Layanan Pengaduan Masyarakat</p>
                            </div>
                            <form action="/masukadmin" method="POST" class="signin-form">
                                @csrf
                                @if (session()->has('loginerror'))
                                    <div class="alert alert-dismissible fade show text-danger" role="alert"><i class="bi bi-info-circle-fill"></i>
                                        {{ session('loginerror') }}                
                                    </div>
                                @endif
                                @if (session()->has('error'))
                                    <div class="alert alert-dismissible fade show text-danger" role="alert">
                                        {{ session('error') }}                
                                    </div>
                                @endif
                                <div class="form-group mb-3">
                                    <label class="label" for="name">Username</label>
                                    <input type="text" class="form-control @error('username') is-invalid @enderror"
                                        placeholder="Username" name="username" autocomplete="off">
                                        @error('username')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                </div>
                                <div class="form-group mb-5">
                                    <label class="label" for="password">Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" placeholder="password"
                                        name="password">
                                        @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                </div>
                                <div>
                                    {{-- <a class="form-control a-login text-center text-light py-2"
                                        href="/dashboard">Masuk</a> --}}
                                    <button class="form-control text-white" type="submit">Masuk</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script src="/login/js/jquery.min.js"></script>
    <script src="/login/js/popper.js"></script>
    <script src="/login/js/bootstrap.min.js"></script>
    <script src="/login/js/main.js"></script>
    <script src="/js/bootstrap.bundle.min.js"></script>


</body>

</html>
