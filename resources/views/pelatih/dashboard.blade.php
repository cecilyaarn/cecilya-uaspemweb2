@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow-lg border-0 rounded-4">

        <div class="card-body p-5">

            {{-- Judul --}}
            <div class="text-center mb-5">

                <h2 class="fw-bold text-pink display-6">
                    👩‍🏫 Dashboard Pelatih
                </h2>

                <p class="text-muted fs-5">
                    Informasi kelas, siswa, jadwal latihan, dan nilai.
                </p>

            </div>

            @if($kelas)

            {{-- Info Pelatih --}}
            <div class="row mb-5">

                <div class="col-md-4">

                    <div class="info-box">

                        <div class="info-icon">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>

                        <div>

                            <h6>Role</h6>

                            <h4>{{ ucfirst(auth()->user()->role) }}</h4>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="info-box">

                        <div class="info-icon">
                            <i class="bi bi-house-heart-fill"></i>
                        </div>

                        <div>

                            <h6>Kelas</h6>

                            <h4>{{ $kelas->nama_kelas }}</h4>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="info-box">

                        <div class="info-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div>

                            <h6>Total Siswa</h6>

                            <h4>{{ $kelas->siswa->count() }} Orang</h4>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Daftar Siswa --}}
            <h4 class="fw-bold text-pink mb-3">
                👧 Daftar Siswa
            </h4>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Nama Siswa</th>

                        <th>Jenis Kelamin</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($kelas->siswa as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->jenis_kelamin }}</td>

                    </tr>

                @endforeach

                </tbody>

            </table>

            <hr class="my-5">

            {{-- Jadwal --}}
            <h4 class="fw-bold text-pink mb-3">
                📅 Jadwal Latihan
            </h4>

            @if($kelas->jadwal->count())

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Hari</th>

                        <th>Jam</th>

                        <th>Ruangan</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($kelas->jadwal as $jadwal)

                    <tr>

                        <td>{{ $jadwal->hari }}</td>

                        <td>{{ $jadwal->jam }}</td>

                        <td>{{ $jadwal->ruangan }}</td>

                    </tr>

                @endforeach

                </tbody>

            </table>
                <hr class="my-5">

            <h4 class="fw-bold text-pink mb-3">
                📊 Nilai Siswa
            </h4>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Wiraga</th>
                        <th>Wirama</th>
                        <th>Wirasa</th>
                        <th>Nilai Akhir</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($kelas->siswa as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->nilai->wiraga ?? '-' }}</td>

                        <td>{{ $item->nilai->wirama ?? '-' }}</td>

                        <td>{{ $item->nilai->wirasa ?? '-' }}</td>

                        <td>

                            <span class="badge bg-success">
                                {{ $item->nilai->nilai_akhir ?? '-' }}
                            </span>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>
            @else

                <div class="alert alert-warning">

                    Belum ada jadwal latihan.

                </div>

            @endif

            @else

            <div class="alert alert-warning">

                Anda belum memiliki kelas.

            </div>

            @endif

        </div>

    </div>

</div>

@endsection