@extends('layouts.app')

@section('content')
<div class="container">

    <div class="mb-3">
        <h2>Data Nilai Siswa</h2>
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
                    
                </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection