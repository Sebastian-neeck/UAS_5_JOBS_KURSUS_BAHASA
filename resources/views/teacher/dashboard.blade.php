<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Teacher') }}
        </h2>
    </x-slot>

    <div class="container-fluid py-4">
        <!-- Welcome Message -->
        <div class="alert alert-primary d-flex align-items-center" role="alert">
            <i class="bi bi-info-circle-fill me-2" style="font-size: 1.5rem;"></i>
            <div>
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Anda dapat mengelola kelas dan melihat peserta.
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Kelas</h6>
                                <h3 class="mb-0">{{ $totalKelas ?? 0 }}</h3>
                            </div>
                            <div class="stat-icon bg-primary text-white">
                                <i class="bi bi-journal-text"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Peserta</h6>
                                <h3 class="mb-0">{{ $totalPeserta ?? 0 }}</h3>
                            </div>
                            <div class="stat-icon bg-success text-white">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Kelas Aktif</h6>
                                <h3 class="mb-0">{{ $kelasAktif ?? 0 }}</h3>
                            </div>
                            <div class="stat-icon bg-warning text-white">
                                <i class="bi bi-play-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Aksi Cepat</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('teacher.kelas') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i> Buat Kelas Baru
                            </a>
                            <a href="{{ route('teacher.kelas') }}" class="btn btn-outline-primary">
                                <i class="bi bi-list-ul me-2"></i> Lihat Semua Kelas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Tips Mengajar</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Siapkan materi sebelum kelas dimulai
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Interaktif dengan peserta secara aktif
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Berikan feedback secara berkala
                            </li>
                            <li>
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Update status kelas secara rutin
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>