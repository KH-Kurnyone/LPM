@can('administrator')
    
<ul class="sidebar-nav" id="sidebar-nav">

    <!-- menambahkan foto -->
    <div class="user-panel px-3 pb-2 d-flex border-bottom border-dark">
        {{-- @if (auth()->user()->foto > 1) --}}
        <img src="/img-galeri/{{ auth()->user()->foto }}" class="rounded-pill shadow-sm border mb-2" width="50"
            alt="" style="min-height: 50px; object-fit:contain;">
        {{-- @else
        <img src="/gambar/profil1.jpg" class="rounded-pill shadow-sm border mb-2" width="50" alt="">
        @endif --}}
        {{-- <a href="#" class="text-decoration-none text-dark h6 p-1 mt-2">Khikmal Kurniawan</a> --}}
        <p class="ms-2 mt-2 fw-bold">{{ auth()->user()->nama }}</p>
    </div>

    {{-- Dashboard --}}
    <li class="nav-item mt-2 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'dashboard' ? 'bg-dark text-white' : '' }}"
            href="/dashboard">
            <span data-feather="home" class="align-text-bottom"></span>
            <svg class="mb-1 me-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                class="bi bi-house-fill" viewBox="0 0 16 16">
                <path
                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5Z" />
                <path d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6Z" />
            </svg> Dashboard
        </a>
    </li><!-- End Dashboard Nav -->

    {{-- Kotak Masuk --}}
    <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'kotakmasuk' ? 'bg-dark text-white' : '' }}"
            href="/kotakmasuk">
            <svg class="mb-1 me-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                class="bi bi-envelope-fill" viewBox="0 0 16 16">
                <path
                    d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
            </svg> Kotak Masuk
        </a>
    </li><!-- End Dashboard Nav -->

    {{-- Tanggapan --}}
    <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'tanggapan' ? 'bg-dark text-white' : '' }}"
            href="/tanggapan">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-chat-dots-fill" viewBox="0 0 16 16">
                    <path
                        d="M16 8c0 3.866-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7zM5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                </svg> Tanggapan</span>
        </a>
    </li><!-- End Dashboard Nav -->

   

    <div class="border-bottom border-dark mt-2"></div>

    {{-- Masyarakat --}}

    {{-- Laporan --}}
    <li class="nav-item mt-2 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'jenis' ? 'bg-dark text-white' : '' }}"
            href="/jenispengaduan">
            <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-text-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M2 12.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
              </svg> Jenis Pengaduan</span>
        </a>
    </li><!-- End Dashboard Nav -->

    <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'masyarakat' ? 'bg-dark text-white' : '' }}"
            href="/datamasyarakat">
            <span class="me-2"><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-person-bounding-box" viewBox="0 0 16 16">
                    <path
                        d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1h-3zM11 .5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 1.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5zM.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5z" />
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                </svg> Data Masyarakat</span>
        </a>
    </li><!-- End Dashboard Nav -->

    {{-- User --}}
    <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'user' ? 'bg-dark text-white' : '' }}" href="/user">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                    <path
                        d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                </svg> Data Petugas</span>
        </a>
    </li><!-- End Dashboard Nav -->

    <div class="border-bottom border-dark mt-2"></div>

     {{-- Laporan --}}
     <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'laporan' ? 'bg-dark text-white' : '' }}"
            href="/laporan">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-journal-text" viewBox="0 0 16 16">
                    <path
                        d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z" />
                    <path
                        d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2z" />
                    <path
                        d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1z" />
                </svg> Laporan</span>
        </a>
    </li><!-- End Dashboard Nav -->

    {{-- Profil --}}
    <li class="nav-item a-menukiri rounded-pill mt-2">
        <a class="nav-link rounded-pill text-dark {{ $title === 'profil' ? 'bg-dark text-white' : '' }}" href="/profil">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                </svg> Profil</span>
        </a>
    </li><!-- End Dashboard Nav -->

</ul>
@endcan

@can('petugas')
    
<ul class="sidebar-nav" id="sidebar-nav">

    <!-- menambahkan foto -->
    <div class="user-panel px-3 pb-2 d-flex border-bottom border-dark">
        <img src="/img-galeri/{{ auth()->user()->foto }}" class="rounded-pill shadow-sm border mb-2" width="50"
            alt="" style="min-height: 50px; object-fit:contain;">
        {{-- <a href="#" class="text-decoration-none text-dark h6 p-1 mt-2">Khikmal Kurniawan</a> --}}
        <p class="ms-2 mt-2 fw-bold">{{ auth()->user()->nama }}</p>
    </div>

    {{-- Dashboard --}}
    <li class="nav-item mt-2 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'dashboard' ? 'bg-dark text-white' : '' }}"
            href="/dashboard">
            <span data-feather="home" class="align-text-bottom"></span>
            <svg class="mb-1 me-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                class="bi bi-house-fill" viewBox="0 0 16 16">
                <path
                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5Z" />
                <path d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6Z" />
            </svg> Dashboard
        </a>
    </li><!-- End Dashboard Nav -->

    {{-- Kotak Masuk --}}
    <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'kotakmasuk' ? 'bg-dark text-white' : '' }}"
            href="/kotakmasuk">
            <svg class="mb-1 me-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                class="bi bi-envelope-fill" viewBox="0 0 16 16">
                <path
                    d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
            </svg> Kotak Masuk
        </a>
    </li><!-- End Dashboard Nav -->

    {{-- Tanggapan --}}
    <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'tanggapan' ? 'bg-dark text-white' : '' }}"
            href="/tanggapan">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-chat-dots-fill" viewBox="0 0 16 16">
                    <path
                        d="M16 8c0 3.866-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7zM5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                </svg> Tanggapan</span>
        </a>
    </li><!-- End Dashboard Nav -->

    {{-- Laporan --}}
    {{-- <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'laporan' ? 'bg-dark text-white' : '' }}"
            href="/laporan">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-journal-text" viewBox="0 0 16 16">
                    <path
                        d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z" />
                    <path
                        d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2z" />
                    <path
                        d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1z" />
                </svg> Laporan</span>
        </a>
    </li> --}}
    <!-- End Dashboard Nav -->

    <div class="border-bottom border-dark mt-2"></div>

    {{-- Masyarakat --}}

    {{-- Laporan --}}
    {{-- <li class="nav-item mt-2 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'jenis' ? 'bg-dark text-white' : '' }}"
            href="/jenispengaduan">
            <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-text-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M2 12.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
              </svg> Jenis Pengaduan</span>
        </a>
    </li> --}}
    <!-- End Dashboard Nav -->

    {{-- <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'masyarakat' ? 'bg-dark text-white' : '' }}"
            href="/datamasyarakat">
            <span class="me-2"><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-person-bounding-box" viewBox="0 0 16 16">
                    <path
                        d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1h-3zM11 .5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 1.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5zM.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5z" />
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                </svg> Data Masyarakat</span>
        </a>
    </li> --}}
    <!-- End Dashboard Nav -->

    {{-- User --}}
    {{-- <li class="nav-item mt-1 a-menukiri rounded-pill">
        <a class="nav-link rounded-pill text-dark {{ $title === 'user' ? 'bg-dark text-white' : '' }}" href="/user">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                    <path
                        d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                </svg> Data Petugas</span>
        </a>
    </li> --}}
    <!-- End Dashboard Nav -->

    {{-- <div class="border-bottom border-dark mt-2"></div> --}}


    {{-- Profil --}}
    <li class="nav-item a-menukiri rounded-pill mt-2">
        <a class="nav-link rounded-pill text-dark {{ $title === 'profil' ? 'bg-dark text-white' : '' }}" href="/profil">
            <span><svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                </svg> Profil</span>
        </a>
    </li><!-- End Dashboard Nav -->

</ul>
@endcan
