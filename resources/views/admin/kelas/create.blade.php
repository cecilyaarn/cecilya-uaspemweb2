@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card">
        <div class="card-header">
            <h3>Tambah Kelas</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Kelas</label>
                    <input type="text"
                           name="nama_kelas"
                           class="form-control"
                           placeholder="Masukkan nama kelas">
                </div>

                <div class="mb-3">
                    <label>Pelatih</label>

                    <select name="user_id" class="form-control">

                        <option value="">-- Pilih Pelatih --</option>

                        @foreach($pelatih as $item)

                            <option value="{{ $item->id }}">
                                {{ $item->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <button class="btn btn-success">
                    Simpan
                </button>

                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection