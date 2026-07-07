@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Edit Nilai</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Siswa</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $nilai->siswa->nama }}"
                           readonly>
                </div>

                <div class="mb-3">
                    <label>Wiraga</label>
                    <input type="number"
                           name="wiraga"
                           class="form-control"
                           value="{{ $nilai->wiraga }}">
                </div>

                <div class="mb-3">
                    <label>Wirama</label>
                    <input type="number"
                           name="wirama"
                           class="form-control"
                           value="{{ $nilai->wirama }}">
                </div>

                <div class="mb-3">
                    <label>Wirasa</label>
                    <input type="number"
                           name="wirasa"
                           class="form-control"
                           value="{{ $nilai->wirasa }}">
                </div>

                <button class="btn btn-success">
                    Update
                </button>

                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection