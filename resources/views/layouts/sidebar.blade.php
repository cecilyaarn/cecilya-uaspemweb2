<div class="sidebar shadow p-4">

    <div class="text-center mb-5">

        <div class="logo-icon">
            🩰
        </div>

        <h2 class="logo-title">
            Sanggar Tari
        </h2>

        <p class="logo-subtitle">
            Srikandi
        </p>

    </div>

    @if(auth()->user()->role == 'admin')

        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="{{ route('pelatih.index') }}">
            <i class="bi bi-person-video3"></i>
            Pelatih
        </a>

        <a href="{{ route('kelas.index') }}">
            <i class="bi bi-building"></i>
            Kelas
        </a>

        <a href="{{ route('siswa.index') }}">
            <i class="bi bi-people"></i>
            Siswa
        </a>

        <a href="{{ route('jadwal.index') }}">
            <i class="bi bi-calendar-week"></i>
            Jadwal
        </a>

        <a href="{{ route('admin.nilai.index') }}">
            <i class="bi bi-bar-chart-line"></i>
            Nilai
        </a>

    @endif
    @if(auth()->user()->role == 'pelatih')

        <a href="{{ route('pelatih.dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="{{ route('nilai.index') }}">
            <i class="bi bi-bar-chart-line"></i>
            Nilai
        </a>

    @endif
    <hr>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button class="btn btn-outline-danger w-100 rounded-pill">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>

    </form>

</div>