<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <title>Buat Akun</title>
</head>

<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center" style="margin-top: 3rem">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="mt-4">
                        <h5 class="text-center"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                fill="currentColor" class="bi bi-send-plus-fill" viewBox="0 0 16 16">
                                <path
                                    d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 1.59 2.498C8 14 8 13 8 12.5a4.5 4.5 0 0 1 5.026-4.47L15.964.686Zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471-.47 1.178Z" />
                                <path
                                    d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Zm-3.5-2a.5.5 0 0 0-.5.5v1h-1a.5.5 0 0 0 0 1h1v1a.5.5 0 0 0 1 0v-1h1a.5.5 0 0 0 0-1h-1v-1a.5.5 0 0 0-.5-.5Z" />
                            </svg> Buat <span class="font-weight-bold text-primary">Akun!</span></h5>
                    </div>
                    <div class="card-body">
                        <form action="/daftar" method="POST">
                            @csrf

                            @if (session()->has('informasi'))
                                <div class="alert alert-info alert-dismissible fade show rounded-pill" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        fill="currentColor" class="bi bi-check2-circle" viewBox="0 0 16 16">
                                        <path
                                            d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0z" />
                                        <path
                                            d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0l7-7z" />
                                    </svg>
                                    {{ session('informasi') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="close"></button>
                                </div>
                            @endif

                            <div class="form-group">
                                <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" placeholder="NIK"
                                    autocomplete="off" >
                                    @error('nik')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                            </div>
                            <div class="form-group mt-3">
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama"
                                    autocomplete="off">
                                    @error('nama')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                            </div>
                            <div class="form-group mt-3">
                                <select name="jk" class="form-select @error('jk') is-invalid @enderror">
                                    <option disabled selected hidden>- Jenis Kelamin -</option>
                                    <option value="Laki-Laki">Laki - Laki</option>
                                    <option value="perempuan">Perempuan</option>
                                </select>
                                @error('jk')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"  placeholder="username"
                                        autocomplete="off">
                                        @error('username')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                </div>
                                <div class="col-6">
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                                        autocomplete="off">
                                        @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <input name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" placeholder="No. Telepon"
                                    autocomplete="off">
                                    @error('no_telepon')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                            </div>
                            <div class="form-group mt-3">
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat" autocomplete="off"></textarea>
                                @error('alamat')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- button register --}}
                            <div class="form-group mt-3">
                                <input type="submit" name="" value="Daftar"
                                    class="rounded-3 form-control btn btn-primary btn-block">
                            </div>
                            <div class="d-md-flex justify-content-md-end mt-2">
                                <p>Sudah punya akun?<a href="/loginaplikasi" class="text-decoration-none"> Login
                                        Aplikasi!</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="/js/bootstrap.bundle.min.js"></script>
</body>

</html>
