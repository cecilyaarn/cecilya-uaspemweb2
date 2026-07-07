@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Tambah Data Pelatih</h2>

    <form action="{{ route('pelatih.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="Perempuan">Perempuan</option>
                <option value="Laki-laki">Laki-laki</option>
            </select>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('pelatih.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection