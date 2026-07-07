@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">

        <h2>Data Nilai</h2>

        <a href="{{ route('pelatih.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Pelatih
        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Wiraga</th>
                        <th>Wirama</th>
                        <th>Wirasa</th>
                    </tr>

                </thead>

                <tbody>

                @foreach($siswa as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->kelas->nama_kelas }}</td>

                        <td>{{ $item->nilai->wiraga ?? '-' }}</td>

                        <td>{{ $item->nilai->wirama ?? '-' }}</td>

                        <td>{{ $item->nilai->wirasa ?? '-' }}</td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection