@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Kelas</h2>

        <a href="{{ route('kelas.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Kelas
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Pelatih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($kelas as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama_kelas }}</td>

                        <td>{{ $item->user->name }}</td>

                        <td>

                            <a href="{{ route('kelas.edit', $item->id) }}"
                            class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('kelas.destroy', $item->id) }}"
                                method="POST"
                                style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center">
                            Belum ada data kelas
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection