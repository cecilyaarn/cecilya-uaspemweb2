@extends('layouts.app')

@section('content')

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg border-0 rounded-4 p-5" style="width:650px; min-height:700px;">

        <div class="text-center mb-5">

            <div style="font-size:80px;">
                🩰
            </div>

            <h1 class="fw-bold text-pink display-4 mb-2">
                Sanggar Tari
            </h1>

            <h2 class="fw-bold mb-3">
                Srikandi
            </h2>

            <p class="text-muted fs-5">
                Silakan login untuk melanjutkan
            </p>

        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">

                <label class="form-label fw-bold fs-5 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control rounded-pill py-3 px-4 fs-5 @error('email') is-invalid @enderror"
                    placeholder="Masukkan email"
                    required
                    autofocus>

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label fw-bold fs-5 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control rounded-pill py-3 px-4 fs-5 @error('password') is-invalid @enderror"
                    placeholder="Masukkan password"
                    required>

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember">

                <label class="form-check-label fs-6" for="remember">
                    Remember Me
                </label>

            </div>

            <button
                type="submit"
                class="btn btn-pink w-100 rounded-pill py-3 fw-bold fs-5">

                Login

            </button>

        </form>

    </div>

</div>

@endsection