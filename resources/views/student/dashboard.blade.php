<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="bi bi-mortarboard me-2"></i>{{ __('Dashboard Student') }}
            </h2>
            <div class="d-flex align-items-center">
                <span class="badge bg-purple me-2">Student</span>
                <span class="badge bg-purple bg-opacity-10 text-purple">
                    <i class="bi bi-person me-1"></i>{{ Auth::user()->name }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Message -->
            <div class="alert alert-success d-flex align-items-center mb-6" role="alert">
                <i class="bi bi-emoji-smile-fill me-3" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Selamat datang, {{ auth()->user()->name }}!</strong> Temukan dan daftar kelas bahasa yang menarik.
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row g-4 mb-6">
                <div class="col-md-3">
                    <div class="card stat-card border-primary border-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Kelas Terdaftar</h6>
                                    <h3 class="mb-0">{{ $totalKelas }}</h3>
                                    <p class="text-muted mb-0">Total kelas yang diikuti</p>
                                </div>
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                                    <i class="bi bi-journal-check fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card border-success border-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Kelas Aktif</h6>
                                    <h3 class="mb-0">{{ $kelasAktif }}</h3>
                                    <p class="text-muted mb-0">Kelas yang sedang berjalan</p>
                                </div>
                                <div class="stat-icon bg-success bg-opacity-10 text-success rounded-circle p-3">
                                    <i class="bi bi-play-circle fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card border-warning border-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Belum Bayar</h6>
                                    <h3 class="mb-0">{{ $belumBayar }}</h3>
                                    <p class="text-muted mb-0">Pendaftaran pending</p>
                                </div>
                                <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                                    <i class="bi bi-clock fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card border-info border-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Total Investasi</h6>
                                    <h3 class="mb-0">
                                        @php
                                            $totalBayar = \App\Models\Pendaftaran::where('student_id', auth()->id())
                                                ->where('status_pembayaran', 'lunas')
                                                ->sum('total_bayar');
                                        @endphp
                                        Rp {{ number_format($totalBayar, 0, ',', '.') }}
                                    </h3>
                                    <p class="text-muted mb-0">Total biaya kursus</p>
                                </div>
                                <div class="stat-icon bg-info bg-opacity-10 text-info rounded-circle p-3">
                                    <i class="bi bi-currency-dollar fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Kelas Tersedia</h5>
                            <a href="{{ route('student.daftar-kelas') }}" class="btn btn-sm btn-primary">
                                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                        <div class="card-body">
                            @php
                                $sampleCourses = [
                                    ['title' => 'English Basic', 'icon' => 'bi-translate', 'color' => 'primary', 'price' => '1.500.000'],
                                    ['title' => 'Business English', 'icon' => 'bi-briefcase', 'color' => 'success', 'price' => '2.500.000'],
                                    ['title' => 'Mandarin Dasar', 'icon' => 'bi-globe-asia-australia', 'color' => 'danger', 'price' => '2.000.000'],
                                    ['title' => 'Japanese Basic', 'icon' => 'bi-flag', 'color' => 'warning', 'price' => '1.800.000'],
                                ];
                            @endphp
                            <div class="row g-3">
                                @foreach($sampleCourses as $course)
                                <div class="col-md-3 col-6">
                                    <div class="card text-center h-100 hover-shadow">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <i class="bi {{ $course['icon'] }} text-{{ $course['color'] }} fs-1"></i>
                                            </div>
                                            <h6 class="card-title fw-bold">{{ $course['title'] }}</h6>
                                            <div class="text-muted small mb-2">
                                                <i class="bi bi-currency-dollar"></i> Rp {{ $course['price'] }}
                                            </div>
                                            <a href="{{ route('student.daftar-kelas') }}" class="btn btn-sm btn-outline-{{ $course['color'] }} w-100 mt-2">Daftar Sekarang</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-lightbulb-fill text-info me-2"></i>Tips Belajar Efektif</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item border-0 px-0 py-2">
                                    <div class="d-flex">
                                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                        <span>Pilih kelas sesuai level kemampuan Anda</span>
                                    </div>
                                </div>
                                <div class="list-group-item border-0 px-0 py-2">
                                    <div class="d-flex">
                                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                        <span>Disiplin dalam mengikuti jadwal kelas</span>
                                    </div>
                                </div>
                                <div class="list-group-item border-0 px-0 py-2">
                                    <div class="d-flex">
                                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                        <span>Aktif berpartisipasi dalam diskusi</span>
                                    </div>
                                </div>
                                <div class="list-group-item border-0 px-0 py-2">
                                    <div class="d-flex">
                                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                        <span>Review materi setelah kelas berakhir</span>
                                    </div>
                                </div>
                                <div class="list-group-item border-0 px-0 py-2">
                                    <div class="d-flex">
                                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                        <span>Gunakan fitur chat untuk bertanya</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <div class="alert alert-info mb-0">
                                    <div class="d-flex">
                                        <i class="bi bi-info-circle-fill me-2"></i>
                                        <div>
                                            <strong>Perhatian:</strong> Pastikan pembayaran lunas agar bisa mengakses materi lengkap.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-link-45deg text-purple me-2"></i>Akses Cepat</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('student.daftar-kelas') }}" class="card text-center text-decoration-none text-dark h-100 hover-lift">
                                        <div class="card-body">
                                            <i class="bi bi-plus-circle-dotted text-primary fs-1 mb-2"></i>
                                            <h6 class="fw-bold mb-1">Daftar Kelas Baru</h6>
                                            <small class="text-muted">Temukan kelas menarik</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('student.pendaftaran') }}" class="card text-center text-decoration-none text-dark h-100 hover-lift">
                                        <div class="card-body">
                                            <i class="bi bi-clipboard-check text-success fs-1 mb-2"></i>
                                            <h6 class="fw-bold mb-1">Status Pendaftaran</h6>
                                            <small class="text-muted">Cek pembayaran</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('student.kelas') }}" class="card text-center text-decoration-none text-dark h-100 hover-lift">
                                        <div class="card-body">
                                            <i class="bi bi-journals text-warning fs-1 mb-2"></i>
                                            <h6 class="fw-bold mb-1">Kelas Aktif</h6>
                                            <small class="text-muted">Lihat progres belajar</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('profile.edit') }}" class="card text-center text-decoration-none text-dark h-100 hover-lift">
                                        <div class="card-body">
                                            <i class="bi bi-gear text-info fs-1 mb-2"></i>
                                            <h6 class="fw-bold mb-1">Pengaturan</h6>
                                            <small class="text-muted">Ubah profil</small>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .stat-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stat-card {
            transition: transform 0.2s;
            border-top-width: 4px !important;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .hover-shadow:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.2s;
        }
        
        .border-2 {
            border-width: 2px !important;
        }
    </style>
</x-app-layout>