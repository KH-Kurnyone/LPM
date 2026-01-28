<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LPM - Print Laporan</title>

    <link href="/assets/css/style.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
</head>

<body style="font-family: 'Times New Roman', Times, serif; font-size: 12px;">

    <div class="row">
        <div class="col-12">
            <img src="/gambar/logociamis.png" alt="" style="width: 60px;" class="logociamis mt-3">

            <div class="text-center  mx-3 my-4">
                <p class="fw-bold" style="font-size: 16px;">LAPORAN PENGADUAN MASYARAKAT</p>
                <p class="fw-bold" style="margin-top: -20px; font-size: 16px;">KEPALA DESA PADARINGAN</p>
                <p class="fw-bold" style="margin-top: -20px; font-size: 16px;">KECAMATAN PURWADADI<p>
                <p style="margin-top: -20px; font-size: 12px;">Jl. Bengkok - Padaringan Kab.Ciamis Tlp.08812891001 Kode Pos 46385</p>
            </div>
        </div>
    </div>
    <div class="border-bottom border-dark mb-1"></div>
    <div class="border-bottom border-dark"></div>

    <table class="table table-bordered my-3 table-sm">
        <thead class="table-secondary">
            <th class="text-center" width="50px">No</th>
            <th class="text-center">Pelapor</th>
            <th class="text-center">Judul Pengaduan</th>
            <th class="text-center">Jenis Pengaduan</th>
            <th class="text-center">Tanggal Pengaduan</th>
            <th class="text-center" width="100px">Status</th>    
        </thead>
        @foreach ($datalaporan as $data)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $data->user->nama }}</td>
                <td>{{ $data->judul_pengaduan }}</td>
                <td class="text-center">{{ $data->kategori->jenis_pengaduan }}</td>
                <td class="text-center">{{ $data->tanggal }}</td>
                <td class="text-center">{{ $data->status_pengaduan }}</td>
            </tr>
        @endforeach
    </table>

    <div class="">
        <p class="fw-bold">Keterangan jumlah data pengaduan berdasarkan status</p>
        <div class="row" style="margin-top: -15px;">
            <div class="col-1 label">Ditinjau</div>
            <div class="col-1">:</div>
            <div class="col-8 " style="margin-left: -3rem;">{{ $dataditinjau }} data</div>
        </div>
        <div class="row">
            <div class="col-1 label">Proses</div>
            <div class="col-1">:</div>
            <div class="col-8 " style="margin-left: -3rem;">{{ $dataproses }} data</div>
        </div>
        <div class="row">
            <div class="col-1 label">Selesai</div>
            <div class="col-1">:</div>
            <div class="col-8 " style="margin-left: -3rem;">{{ $dataselesai }} data</div>
        </div>
    </div>

    <div class="mx-5 float-end">
        <p class="" style="margin-top: 100px;">Kepala Desa Padaringan,</p>
        <p class="fw-bold" style="margin-top: 80px;">Nama Lengkap</p>
        <p class="fw-bold" style="margin-top: -15px;">NIP:</p>
    </div>

    <script>
        addEventListener('load',function myfunction(){
            window.print()
        });
    </script>
</body>


</html>
