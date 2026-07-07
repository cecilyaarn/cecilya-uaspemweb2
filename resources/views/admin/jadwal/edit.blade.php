@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Edit Jadwal Latihan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Kelas</label>

                    <select name="kelas_id" class="form-control">

                        @foreach($kelas as $item)

                        <option value="{{ $item->id }}"
                            {{ $jadwal->kelas_id == $item->id ? 'selected' : '' }}>

                            {{ $item->nama_kelas }}

                        </option>

                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label>Hari</label>

                    <input
                        type="text"
                        name="hari"
                        class="form-control"
                        value="{{ $jadwal->hari }}">
                </div>

                <div class="mb-3">
                    <label>Jam</label>

                    <input
                        type="text"
                        name="jam"
                        class="form-control"
                        value="{{ $jadwal->jam }}">
                </div>

                <div class="mb-3">
                    <label>Ruangan</label>

                    <input
                        type="text"
                        name="ruangan"
                        class="form-control"
                        value="{{ $jadwal->ruangan }}">
                </div>

                <button class="btn btn-success">
                    Update
                </button>

                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection