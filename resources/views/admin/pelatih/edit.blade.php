@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Edit Data Pelatih</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('pelatih.update', $pelatih->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $pelatih->nama) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Jenis Kelamin</label>

                    <select name="jenis_kelamin" class="form-control">

                        <option value="L"
                        {{ $pelatih->jenis_kelamin == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="P"
                        {{ $pelatih->jenis_kelamin == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label>No HP</label>

                    <input type="text"
                           name="no_hp"
                           class="form-control"
                           value="{{ old('no_hp', $pelatih->no_hp) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>

                    <textarea name="alamat"
                              class="form-control"
                              required>{{ old('alamat', $pelatih->alamat) }}</textarea>
                </div>

                <button class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('pelatih.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection