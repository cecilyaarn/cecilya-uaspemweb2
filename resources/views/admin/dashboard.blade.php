@extends('layouts.app')

@section('content')

<div class="text-center mb-5">

    <h1 class="dashboard-title">
        Dashboard Admin
    </h1>

    <p class="dashboard-subtitle">
        Kelola seluruh data Sanggar Tari Srikandi
    </p>

</div>

<div class="row g-4">

    <!-- Pelatih -->
    <div class="col-lg-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h5>👩 Pelatih</h5>
                    <h1>{{ $jumlahPelatih }}</h1>
                    <p class="mb-0">Total Pelatih Aktif</p>
                </div>

                <i class="bi bi-person-video3 card-icon"></i>

            </div>
        </div>
    </div>

    <!-- Kelas -->
    <div class="col-lg-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h5>🏫 Kelas</h5>
                    <h1>{{ $jumlahKelas }}</h1>
                    <p class="mb-0">Total Kelas</p>
                </div>

                <i class="bi bi-building card-icon"></i>

            </div>
        </div>
    </div>

    <!-- Siswa -->
    <div class="col-lg-4">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h5>👧 Siswa</h5>
                    <h1>{{ $jumlahSiswa }}</h1>
                    <p class="mb-0">Total Siswa</p>
                </div>

                <i class="bi bi-people-fill card-icon"></i>

            </div>
        </div>
    </div>

    <!-- Jadwal -->
    <div class="col-lg-6">
        <div class="card bg-info text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h5>📅 Jadwal</h5>
                    <h1>{{ $jumlahJadwal }}</h1>
                    <p class="mb-0">Jadwal Latihan</p>
                </div>

                <i class="bi bi-calendar-event card-icon"></i>

            </div>
        </div>
    </div>

    <!-- Nilai -->
    <div class="col-lg-6">
        <div class="card bg-danger text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h5>📈 Nilai</h5>
                    <h1>{{ $jumlahNilai }}</h1>
                    <p class="mb-0">Data Penilaian</p>
                </div>

                <i class="bi bi-bar-chart-line-fill card-icon"></i>

            </div>
        </div>
    </div>

</div>

<!-- Bagian bawah -->
<div class="row mt-5">

    <div class="col-lg-6 mb-4">

        <div class="card h-100">

            <div class="card-body d-flex align-items-center">

                <div class="me-4">
                    <i class="bi bi-stars text-pink" style="font-size:70px;"></i>
                </div>

                <div>

                    <h3 class="fw-bold text-pink">
                        Selamat Datang!
                    </h3>

                    <p class="mb-0">
                        Kelola data pelatih, kelas, siswa, jadwal latihan,
                        dan nilai dengan mudah melalui dashboard ini.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-6 mb-4">

        <div class="card h-100">

            <div class="card-body d-flex align-items-center">

                <div class="me-4">
                    <i class="bi bi-quote text-pink" style="font-size:70px;"></i>
                </div>

                <div>

                    <h3 class="fw-bold text-pink">
                        Motivasi
                    </h3>

                    <blockquote class="mb-0">
                        "Teruslah menari dan berkarya,
                        karena setiap gerakan adalah
                        sebuah seni yang indah."
                    </blockquote>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection