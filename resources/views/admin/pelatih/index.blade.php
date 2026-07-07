@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Data Pelatih</h2>

    <a href="{{ route('pelatih.create') }}" class="btn btn-primary mb-3">
        + Tambah Pelatih
    </a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($pelatih as $item)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jenis_kelamin }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->alamat }}</td>
                <td>

                    <a href="{{ route('pelatih.edit',$item->id) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('pelatih.destroy',$item->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Yakin ingin menghapus?')"
                            class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </form>

                </td>
            </tr>

        @empty

            <tr>
                <td colspan="6" class="text-center">
                    Belum ada data pelatih
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>
@endsection