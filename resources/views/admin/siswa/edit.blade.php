@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Edit Data Siswa</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama</label>
                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="{{ old('nama', $siswa->nama) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label>Jenis Kelamin</label>

                    <select name="jenis_kelamin" class="form-control">

                        <option value="L"
                        {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="P"
                        {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>

                </div>

                <div class="mb-3">
                    <label>Tanggal Lahir</label>

                    <input
                        type="date"
                        name="tanggal_lahir"
                        class="form-control"
                        value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
                </div>

                <div class="mb-3">
                    <label>Alamat</label>

                    <textarea
                        name="alamat"
                        class="form-control">{{ old('alamat', $siswa->alamat) }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Kelas</label>

                    <select name="kelas_id" class="form-control">

                        @foreach($kelas as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ $item->id == $siswa->kelas_id ? 'selected' : '' }}>

                                {{ $item->nama_kelas }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <button class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection