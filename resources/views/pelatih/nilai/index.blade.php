@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>Data Nilai Siswa</h2>

        <a href="{{ route('nilai.create') }}" class="btn btn-primary">
            Tambah Nilai
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Wiraga</th>
                            <th>Wirama</th>
                            <th>Wirasa</th>
                            <th>Nilai Akhir</th>
                            <th>Predikat</th>
                            <th>Aksi</th>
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

                    <td>{{ $item->nilai->nilai_akhir ?? '-' }}</td>

                    <td>
                        @if($item->nilai)

                            @if($item->nilai->nilai_akhir >= 90)
                                A
                            @elseif($item->nilai->nilai_akhir >= 80)
                                B
                            @elseif($item->nilai->nilai_akhir >= 70)
                                C
                            @else
                                D
                            @endif

                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($item->nilai)
                            <a href="{{ route('nilai.edit', $item->nilai->id) }}"
                            class="btn btn-warning btn-sm">
                                Edit
                            </a>
                        @else
                            -
                        @endif
                    </td>
                </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection