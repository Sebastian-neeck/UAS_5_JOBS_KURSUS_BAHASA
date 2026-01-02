<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas - Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #7209b7;
            --secondary-color: #560bad;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            color: white;
            position: fixed;
            width: 250px;
            z-index: 1000;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            font-weight: 500;
        }
        
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        
        .course-header {
            background: linear-gradient(135deg, #7209b7 0%, #560bad 100%);
            color: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: #f8f9fa;
            border-left: 4px solid var(--primary-color);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .price-box {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 2px solid var(--primary-color);
        }
        
        .progress-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: conic-gradient(var(--primary-color) 0% 75%, #e9ecef 75% 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
        
        .progress-circle::after {
            content: '';
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            position: absolute;
        }
        
        .btn-purple {
            background-color: #7209b7;
            border-color: #7209b7;
            color: white;
        }
        
        .btn-purple:hover {
            background-color: #560bad;
            border-color: #560bad;
            color: white;
        }
        
        .badge-purple {
            background-color: rgba(114, 9, 183, 0.1);
            color: #7209b7;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Student Sidebar -->
            <div class="sidebar">
                <div class="p-3">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-mortarboard text-purple" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="mb-1 fw-bold">{{ Auth::user()->name }}</h6>
                        <small class="text-white-50">Student</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.kelas') }}">
                                <i class="bi bi-journal-text me-2"></i> Kelas Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.daftar-kelas') }}">
                                <i class="bi bi-plus-circle me-2"></i> Daftar Kelas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.pendaftaran') }}">
                                <i class="bi bi-clipboard-check me-2"></i> Pendaftaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.riwayat-kelas') }}">
                                <i class="bi bi-clock-history me-2"></i> Riwayat Kelas
                            </a>
                        </li>
                        <hr class="my-2 opacity-25">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link w-100 text-start bg-transparent border-0">
                                    <i class="bi bi-box-arrow-right me-2"></i> Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                    <div class="container-fluid px-4">
                        <a class="navbar-brand fw-bold text-purple" href="{{ route('student.dashboard') }}">
                            <i class="bi bi-translate me-2"></i>Sistem Kursus Bahasa
                        </a>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-purple me-3">Student Panel</span>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <div class="container-fluid p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mb-4">
                        <a href="{{ route('student.kelas') }}" class="btn btn-outline-purple">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas Saya
                        </a>
                    </div>

                    <!-- Course Header -->
                    <div class="course-header">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h1 class="fw-bold mb-3">{{ $kelas->nama_kelas }}</h1>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-white text-purple me-2">{{ $kelas->jenisKursus->level ?? 'N/A' }}</span>
                                    <span class="badge bg-white bg-opacity-25 text-white me-2">
                                        {{ ucfirst($kelas->status) }}
                                    </span>
                                    @if($isRegistered)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Terdaftar
                                    </span>
                                    @endif
                                </div>
                                <p class="mb-0 opacity-75">{{ $kelas->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="price-box">
                                    <h6 class="text-muted mb-2">Biaya Kursus</h6>
                                    <h2 class="fw-bold text-primary mb-0">
                                        Rp {{ number_format($kelas->harga ?? $kelas->jenisKursus->harga ?? 0, 0, ',', '.') }}
                                    </h2>
                                    @if($kelas->harga && $kelas->harga != $kelas->jenisKursus->harga)
                                        <small class="text-muted">
                                            <s>Rp {{ number_format($kelas->jenisKursus->harga, 0, ',', '.') }}</s>
                                            <span class="badge bg-success ms-1">Diskon!</span>
                                        </small>
                                    @endif
                                    <hr class="my-3">
                                    <small class="text-muted d-block mb-2">
                                        <i class="bi bi-info-circle me-1"></i>
                                        {{ $kelas->jenisKursus->nama ?? 'N/A' }}
                                    </small>
                                    @if(!$isRegistered && $kelas->terisi < $kelas->kapasitas && $kelas->status == 'buka')
                                        <a href="{{ route('student.daftar-kelas') }}" class="btn btn-purple w-100 mt-2">
                                            <i class="bi bi-plus-circle me-1"></i> Daftar Kelas Ini
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="row">
                        <!-- Left Column: Course Details -->
                        <div class="col-md-8">
                            <!-- Course Information -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-4"><i class="bi bi-info-circle me-2"></i>Informasi Kelas</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="info-card">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-person-badge text-purple me-2 fs-5"></i>
                                                    <h6 class="mb-0">Pengajar</h6>
                                                </div>
                                                <p class="fw-bold mb-0">{{ $kelas->teacher->name ?? 'N/A' }}</p>
                                                <small class="text-muted">Pengajar utama kelas</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-card">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-calendar text-purple me-2 fs-5"></i>
                                                    <h6 class="mb-0">Periode Kelas</h6>
                                                </div>
                                                <p class="fw-bold mb-0">
                                                    {{ $kelas->tanggal_mulai ? date('d M Y', strtotime($kelas->tanggal_mulai)) : '-' }}
                                                    s/d
                                                    {{ $kelas->tanggal_selesai ? date('d M Y', strtotime($kelas->tanggal_selesai)) : '-' }}
                                                </p>
                                                <small class="text-muted">Durasi: {{ $kelas->jenisKursus->durasi_jam ?? 0 }} jam</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-card">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-clock text-purple me-2 fs-5"></i>
                                                    <h6 class="mb-0">Jadwal</h6>
                                                </div>
                                                <p class="fw-bold mb-0">
                                                    @if($kelas->jadwal)
                                                        {{ \Carbon\Carbon::parse($kelas->jadwal)->format('H:i') }}
                                                    @else
                                                        -
                                                    @endif
                                                </p>
                                                <small class="text-muted">Waktu belajar per sesi</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-card">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-people text-purple me-2 fs-5"></i>
                                                    <h6 class="mb-0">Kuota</h6>
                                                </div>
                                                <p class="fw-bold mb-0">
                                                    {{ $kelas->terisi ?? 0 }} / {{ $kelas->kapasitas ?? 0 }} peserta
                                                </p>
                                                <small class="text-muted">
                                                    @if($kelas->terisi >= $kelas->kapasitas)
                                                        <span class="text-danger">Kelas penuh</span>
                                                    @else
                                                        <span class="text-success">{{ $kelas->kapasitas - $kelas->terisi }} kursi tersedia</span>
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Course Description -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3"><i class="bi bi-journal-text me-2"></i>Deskripsi Lengkap</h5>
                                    <p>{{ $kelas->deskripsi ?? 'Tidak ada deskripsi tersedia untuk kelas ini.' }}</p>
                                    
                                    <h6 class="fw-bold mt-4 mb-3">Jenis Kursus</h6>
                                    <div class="alert alert-light border">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small class="text-muted">Nama Kursus</small>
                                                <div class="fw-bold">{{ $kelas->jenisKursus->nama ?? 'N/A' }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted">Level</small>
                                                <div class="fw-bold">{{ $kelas->jenisKursus->level ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Learning Outcomes -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3"><i class="bi bi-check-circle me-2"></i>Apa yang Akan Dipelajari</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            Dasar-dasar bahasa {{ $kelas->jenisKursus->nama ?? 'bahasa asing' }}
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            Percakapan sehari-hari
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            Tata bahasa dasar
                                        </li>
                                        <li class="mb-2">
                                            <i class="bi bi-check text-success me-2"></i>
                                            Kosakata penting
                                        </li>
                                        <li>
                                            <i class="bi bi-check text-success me-2"></i>
                                            Latihan praktek
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Registration & Payment Info -->
                        <div class="col-md-4">
                            <!-- Registration Status -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2"></i>Status Pendaftaran</h5>
                                    @if($isRegistered)
                                        @php
                                            $pendaftaran = $kelas->pendaftaran->first();
                                            $statusColors = [
                                                'lunas' => 'success',
                                                'pending' => 'warning',
                                                'gagal' => 'danger'
                                            ];
                                        @endphp
                                        <div class="text-center">
                                            <div class="progress-circle mb-3">
                                                <div class="position-relative z-1 text-center">
                                                    <span class="fw-bold fs-4">{{ $pendaftaran->persentase_kehadiran ?? 0 }}%</span>
                                                </div>
                                            </div>
                                            <h6 class="fw-bold">Kehadiran</h6>
                                            <p class="text-muted">Progress belajar Anda</p>
                                        </div>
                                        
                                        <div class="mt-4">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="text-center p-2 border rounded">
                                                        <small class="text-muted d-block">Status Bayar</small>
                                                        <span class="badge bg-{{ $statusColors[$pendaftaran->status_pembayaran] ?? 'secondary' }}">
                                                            {{ ucfirst($pendaftaran->status_pembayaran) }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center p-2 border rounded">
                                                        <small class="text-muted d-block">Nilai</small>
                                                        <div class="fw-bold @if($pendaftaran->nilai_akhir >= 75) text-success @elseif($pendaftaran->nilai_akhir >= 60) text-warning @else text-danger @endif">
                                                            {{ $pendaftaran->nilai_akhir ?? '-' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-4">
                                            <a href="{{ route('student.pendaftaran') }}" class="btn btn-outline-purple w-100">
                                                <i class="bi bi-eye me-1"></i> Lihat Detail Pendaftaran
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="bi bi-journal-plus text-muted" style="font-size: 3rem;"></i>
                                            <h6 class="fw-bold mt-3">Anda Belum Terdaftar</h6>
                                            <p class="text-muted">Daftar sekarang untuk mengakses kelas ini</p>
                                            @if($kelas->terisi < $kelas->kapasitas && $kelas->status == 'buka')
                                                <a href="{{ route('student.daftar-kelas') }}" class="btn btn-purple w-100">
                                                    <i class="bi bi-plus-circle me-1"></i> Daftar Sekarang
                                                </a>
                                            @else
                                                <button class="btn btn-secondary w-100" disabled>
                                                    <i class="bi bi-lock me-1"></i> Kelas Tidak Tersedia
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Payment Information -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3"><i class="bi bi-currency-dollar me-2"></i>Informasi Pembayaran</h5>
                                    <div class="alert alert-light border">
                                        <h6 class="fw-bold">Metode Pembayaran</h6>
                                        <p class="mb-2">{{ $kelas->payment_method ?? 'Transfer Bank' }}</p>
                                        
                                        <h6 class="fw-bold mt-3">Rekening Tujuan</h6>
                                        <p class="mb-2">{{ $kelas->payment_account ?? 'Belum diatur' }}</p>
                                        
                                        @if($kelas->payment_instructions)
                                        <h6 class="fw-bold mt-3">Instruksi Pembayaran</h6>
                                        <p class="mb-0 small">{{ $kelas->payment_instructions }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Course Stats -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart me-2"></i>Statistik Kelas</h5>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="text-center p-3 border rounded">
                                                <i class="bi bi-people text-primary fs-4 d-block mb-2"></i>
                                                <div class="fw-bold">{{ $kelas->terisi ?? 0 }}</div>
                                                <small class="text-muted">Peserta</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center p-3 border rounded">
                                                <i class="bi bi-clock text-warning fs-4 d-block mb-2"></i>
                                                <div class="fw-bold">{{ $kelas->jenisKursus->durasi_jam ?? 0 }}</div>
                                                <small class="text-muted">Jam</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center p-3 border rounded">
                                                <i class="bi bi-calendar-week text-success fs-4 d-block mb-2"></i>
                                                <div class="fw-bold">
                                                    @if($kelas->tanggal_mulai && $kelas->tanggal_selesai)
                                                        {{ \Carbon\Carbon::parse($kelas->tanggal_mulai)->diffInWeeks($kelas->tanggal_selesai) }}
                                                    @else
                                                        -
                                                    @endif
                                                </div>
                                                <small class="text-muted">Minggu</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center p-3 border rounded">
                                                <i class="bi bi-mortarboard text-danger fs-4 d-block mb-2"></i>
                                                <div class="fw-bold">{{ $kelas->jenisKursus->level ?? '-' }}</div>
                                                <small class="text-muted">Level</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Alert auto dismiss
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    setTimeout(() => bsAlert.close(), 5000);
                });
            }, 3000);
            
            // Update progress circle based on attendance
            const progressCircle = document.querySelector('.progress-circle');
            if (progressCircle) {
                const attendance = {{ $isRegistered ? ($kelas->pendaftaran->first()->persentase_kehadiran ?? 0) : 0 }};
                progressCircle.style.background = `conic-gradient(var(--primary-color) 0% ${attendance}%, #e9ecef ${attendance}% 100%)`;
            }
        });
    </script>
</body>
</html>