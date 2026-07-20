@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Data Kelas</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Kelas</label>

                    <input
                        type="text"
                        name="nama_kelas"
                        class="form-control"
                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label>Pelatih</label>

                    <select name="user_id" class="form-control">

                        @foreach($pelatih as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ $item->id == $kelas->user_id ? 'selected' : '' }}>

                                {{ $item->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection