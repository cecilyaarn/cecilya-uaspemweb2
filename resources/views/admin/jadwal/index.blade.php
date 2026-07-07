@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h2>Data Jadwal Latihan</h2>

        <a href="{{ route('jadwal.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Ruangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($jadwal as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->kelas->nama_kelas }}</td>

                        <td>{{ $item->hari }}</td>

                        <td>{{ $item->jam }}</td>

                        <td>{{ $item->ruangan }}</td>

                        <td>

                            <a href="{{ route('jadwal.edit', $item->id) }}"
                            class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('jadwal.destroy', $item->id) }}"
                                method="POST"
                                style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection