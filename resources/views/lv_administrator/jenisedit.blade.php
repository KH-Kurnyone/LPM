@extends('master.administrator.kerangka')
<title>LPM - Edit Jenis</title>
@section('container')
    {{-- label --}}
    <div class="col-md-8">
        <h3 class="h3 mt-2 text-dark mb-3"><a href="/jenispengaduan" class="bi bi-chevron-left text-secondary me-3"></a>Edit
            Jenis</h3>
    </div>

    <div class="row">
        <div class="col-md-5 col-lg-5">
            <div class="card border-dark" style="border-radius: 5px;">
                <form action="/jenispengaduan/{{ $editjenis->id }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mt-4 me-4 ms-4 mb-4">
                        <h6><label for="">Nama Jenis Pengaduan</label></h6>
                        <input type="text"
                            class="form-control border-dark @error('jenis_pengaduan') is-invalid @enderror" name="jenis_pengaduan"
                            autocomplete="off" value="{{ $editjenis->jenis_pengaduan }}">
                        @error('jenis_pengaduan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="me-4 ms-4 mb-4 d-md-flex justify-content-end">
                        <button class="btn btn-primary ">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-7 col-lg-7">
            <div class="card border-dark " style="border-radius: 5px;">
                <div class="table-responsive mx-3 my-3">
                    <table class="table table-bordered">
                        <thead class="table-secondary">
                            <th class="text-center" width="50px">No</th>
                            <th class="text-center">Jenis Pengaduan</th>
                        </thead>
                        @foreach ($jenis as $jenisnya)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $jenisnya->jenis_pengaduan }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
