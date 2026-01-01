<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Student') }}
        </h2>
    </x-slot>

    <div class="container py-4">
        <!-- Welcome Message -->
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="bi bi-emoji-smile-fill me-2" style="font-size: 1.5rem;"></i>
            <div>
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Temukan dan daftar kelas bahasa yang menarik.
            </div>
        </div>

        <!-- DEBUG INFO (HAPUS SETELAH BERHASIL) -->
        @if(isset($debugData))
        <div class="alert alert-info mb-4">
            <h6><i class="bi bi-bug me-2"></i>Debug Info - Student Dashboard</h6>
            <div class="mt-2">
                <strong>Student ID:</strong> {{ $debugData['student_id'] }}<br>
                <strong>Student Name:</strong> {{ $debugData['student_name'] }}<br>
                <strong>Total Pendaftaran:</strong> {{ $debugData['total_pendaftaran'] }}<br>
                <strong>Kelas Aktif Count:</strong> {{ $debugData['kelas_aktif_count'] }}<br>
                <strong>Details:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($debugData['details'] as $detail)
                    <li>
                        Kelas ID: {{ $detail['kelas_id'] }} | 
                        Status: <span class="badge bg-{{ in_array($detail['kelas_status'], ['buka', 'berjalan']) ? 'success' : 'secondary' }}">
                            {{ $detail['kelas_status'] }}
                        </span> | 
                        Nama: {{ $detail['kelas_nama'] }}
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card stat-card border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Kelas Terdaftar</h6>
                                <h3 class="mb-0">{{ $totalKelas }}</h3>
                                <p class="text-muted mb-0">Total kelas yang diikuti</p>
                            </div>
                            <div class="stat-icon bg-primary text-white">
                                <i class="bi bi-journal-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Kelas Aktif</h6>
                                <h3 class="mb-0">{{ $kelasAktif }}</h3>
                                <p class="text-muted mb-0">Kelas yang sedang berjalan</p>
                            </div>
                            <div class="stat-icon bg-success text-white">
                                <i class="bi bi-play-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Kelas Tersedia</h5>
                        <a href="{{ route('student.daftar-kelas') }}" class="btn btn-sm btn-primary">
                            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @php
                                $sampleCourses = [
                                    ['title' => 'English Basic', 'icon' => 'bi-translate', 'color' => 'primary'],
                                    ['title' => 'Business English', 'icon' => 'bi-briefcase', 'color' => 'success'],
                                    ['title' => 'Mandarin Dasar', 'icon' => 'bi-globe-asia-australia', 'color' => 'danger'],
                                    ['title' => 'Japanese Basic', 'icon' => 'bi-flag', 'color' => 'warning'],
                                ];
                            @endphp
                            @foreach($sampleCourses as $course)
                            <div class="col-md-3 col-6">
                                <div class="card text-center h-100">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <i class="bi {{ $course['icon'] }} text-{{ $course['color'] }}" style="font-size: 2rem;"></i>
                                        </div>
                                        <h6 class="card-title">{{ $course['title'] }}</h6>
                                        <a href="{{ route('student.daftar-kelas') }}" class="btn btn-sm btn-outline-{{ $course['color'] }} mt-2">Lihat</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Tips Belajar</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3">
                                <div class="d-flex">
                                    <i class="bi bi-lightbulb text-warning me-2" style="font-size: 1.2rem;"></i>
                                    <span>Pilih kelas sesuai level kemampuan</span>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex">
                                    <i class="bi bi-clock text-info me-2" style="font-size: 1.2rem;"></i>
                                    <span>Disiplin dalam mengikuti jadwal</span>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex">
                                    <i class="bi bi-chat-dots text-success me-2" style="font-size: 1.2rem;"></i>
                                    <span>Aktif berpartipasi dalam kelas</span>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex">
                                    <i class="bi bi-book text-primary me-2" style="font-size: 1.2rem;"></i>
                                    <span>Review materi setelah kelas</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>