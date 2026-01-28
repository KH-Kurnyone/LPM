<!doctype html>
<html lang="en">

<head>
    <title>Login Aplikasi</title>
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
    <section class="p-3">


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
                                <h3 class="">Login Aplikasi</h3>
                                <p class="mb-3">Layanan Pengaduan Masyarakat</p>
                            </div>
                            <form action="/masuk" method="POST" class="signin-form">
                                @csrf
                                @if (session()->has('loginerror'))
                                    <div class="alert alert-dismissible fade show text-danger" role="alert">
                                        {{ session('loginerror') }}
                                        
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
                                <div class="form-group mb-4">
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
                                <div class="mt-2 d-md-flex justify-content-md-end">
                                    <p>Belum punya akun?<a href="/daftar" class="text-decoration-none text-primary"> Daftar!</a></p>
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
