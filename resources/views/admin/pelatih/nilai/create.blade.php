@extends('layouts.app')

@section('content')

<div class="container">

<div class="card">

<div class="card-header">

<h3>Input Nilai Siswa</h3>

</div>

<div class="card-body">

<form action="{{ route('nilai.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Siswa</label>

<select name="siswa_id" class="form-control">

@foreach($siswa as $item)

<option value="{{ $item->id }}">

{{ $item->nama }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Wiraga</label>

<input type="number" class="form-control" name="wiraga">

</div>

<div class="mb-3">

<label>Wirama</label>

<input type="number" class="form-control" name="wirama">

</div>

<div class="mb-3">

<label>Wirasa</label>

<input type="number" class="form-control" name="wirasa">

</div>

<button class="btn btn-success">

Simpan

</button>

</form>

</div>

</div>

</div>

@endsection