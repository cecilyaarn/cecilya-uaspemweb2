@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card">

        <div class="card-header">
            <h3>Tambah Jadwal Latihan</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('jadwal.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label>Kelas</label>

                    <select name="kelas_id" class="form-control">

                        @foreach($kelas as $item)

                            <option value="{{ $item->id }}">
                                {{ $item->nama_kelas }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">
                    <label>Hari</label>
                    <input type="text" name="hari" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jam</label>
                    <input type="text" name="jam" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Ruangan</label>
                    <input type="text" name="ruangan" class="form-control">
                </div>

                <button class="btn btn-success">
                    Simpan Jadwal
                </button>

            </form>

        </div>

    </div>

</div>
@endsection