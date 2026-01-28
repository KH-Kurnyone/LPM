 @extends('master.administrator.kerangka')
 @section('container')
     <div class="text-dark mb-3">
         <h2 class="fw-semibold"><svg class="mb-1 me-2" xmlns="http://www.w3.org/2000/svg" width="35" height="35"
                 fill="currentColor" class="bi bi-house-fill" viewBox="0 0 16 16">
                 <path
                     d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5Z" />
                 <path d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6Z" />
             </svg>Dashboard</h2>
     </div><!-- End Page Title -->

     @if (session()->has('informasi'))
         <div class="alert alert-info alert-dismissible fade show rounded-pill mt-2" role="alert">
             <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                 class="bi bi-check2-circle" viewBox="0 0 16 16">
                 <path
                     d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0z" />
                 <path
                     d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0l7-7z" />
             </svg>
             {{ session('informasi') }} {{ auth()->user()->nama }}
             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
         </div>
     @endif

     <section class="section dashboard">
         <div class="row">

             <!-- Left side columns -->
             <div class="col-lg-12">
                 <div class="row">

                     <!-- Data Kelas Card -->
                     <div class="col-xxl-4 col-md-6">
                         <div class="card card-border border-secondary shadow"
                             style="background-color: rgba(242, 242, 242, 0.838)">

                             <div class="filter">
                                 <a class="icon" href="/masyarakat"><i class="bi bi-chevron-right"></i></a>
                             </div>

                             <div class="card-body">

                                 <div class="align-items-center">
                                     <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                         <span class="fs-1 ms-3">{{ $datamasyarakat }}</span>
                                     </div>
                                     <div class="fiturname">
                                         <span class="fitur-name">Masyarakat</span> <br>
                                         <p>Jumlah data masyarakat</p>
                                     </div>
                                 </div>
                             </div>

                         </div>
                     </div><!-- End Data Kelas Card -->

                     <!-- Data Kelas Card -->
                     <div class="col-xxl-4 col-md-6">
                         <div class="card card-border border-secondary shadow"
                             style="background-color: rgba(242, 242, 242, 0.838)">

                             <div class="filter">
                                 <a class="icon" href="/kotakmasuk"><i class="bi bi-chevron-right"></i></a>
                             </div>

                             <div class="card-body">

                                 <div class="align-items-center">

                                     <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                         <span class="fs-1 ms-3">{{ $datakotakmasuk }}</span>
                                     </div>
                                     <div class="fiturname">
                                         <span class="fitur-name">Data Pengaduan</span> <br>
                                         <p>Jumlah data pengaduan masyarakat</p>

                                     </div>
                                 </div>
                             </div>

                         </div>
                     </div><!-- End Data Kelas Card -->


                     <div class="text-dark">
                         <h2 class="fw-semibold">Status</h2>
                     </div>

                     <!-- Data Kelas Card -->
                     <div class="col-xxl-4 col-md-4">
                         <div class="card blue-card info-card revenue2-card">

                             <div class="card-body">

                                 <div class="align-items-center">
                                     <div
                                         class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                                         <span>{{ $dataditinjau }}</span>
                                     </div>
                                     <div class="fiturname">
                                         <span class="fitur-name">Ditinjau</span> <br>
                                         <p>Status pengaduan</p>

                                     </div>
                                 </div>
                             </div>

                         </div>
                     </div><!-- End Data Kelas Card -->

                     <!-- Data Kelas Card -->
                     <div class="col-xxl-4 col-md-4">
                         <div class="card yellow-card info-card revenue3-card">

                             <div class="card-body">

                                 <div class="align-items-center">
                                     <div
                                         class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                                         <span>{{ $dataproses }}</span>
                                     </div>
                                     <div class="fiturname">
                                         <span class="fitur-name">Proses</span> <br>
                                         <p>Status pengaduan</p>

                                     </div>
                                 </div>
                             </div>

                         </div>
                     </div><!-- End Data Kelas Card -->

                     <!-- Data Kelas Card -->
                     <div class="col-xxl-4 col-md-4">
                         <div class="card green-card info-card revenue4-card">

                             <div class="card-body">

                                 <div class="align-items-center">
                                     <div
                                         class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light">
                                         <span>{{ $dataselesai }}</span>
                                     </div>
                                     <div class="fiturname">
                                         <span class="fitur-name">Selesai</span> <br>
                                         <p>Status pengaduan</p>

                                     </div>
                                 </div>
                             </div>

                         </div>
                     </div><!-- End Data Kelas Card -->


                 </div>
             </div><!-- End Left side columns -->


         </div>
     </section>
 @endsection
