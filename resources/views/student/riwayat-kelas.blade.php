<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kelas - Student</title>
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
        
        .history-card {
            transition: transform 0.3s;
            border-left: 4px solid #7209b7;
            height: 100%;
        }
        
        .history-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .certificate-badge {
            background: linear-gradient(135deg, #f8961e 0%, #f3722c 100%);
            color: white;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #7209b7 0%, #560bad 100%);
            color: white;
            border: none;
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #7209b7;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -36px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #7209b7;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #7209b7;
        }
        
        .price-tag {
            background: linear-gradient(135deg, #7209b7 0%, #560bad 100%);
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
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
                            <a class="nav-link active" href="{{ route('student.riwayat-kelas') }}">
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
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-clock-history me-2"></i> Riwayat Kelas</h4>
                            <p class="text-muted mb-0">Lihat riwayat kelas yang telah Anda ikuti</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-purple bg-opacity-10 text-purple px-3 py-2 me-3">
                                <i class="bi bi-journal-check me-1"></i> Total: {{ $riwayat->count() }} Kelas Selesai
                            </span>
                            <a href="{{ route('student.kelas') }}" class="btn btn-outline-purple">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas Aktif
                            </a>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0">Total Jam Belajar</h6>
                                            <h4 class="fw-bold mb-0 text-white">
                                                {{ $totalJamBelajar }} jam
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-clock-history text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success bg-opacity-10 border-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 text-success">Kelas Lulus</h6>
                                            <h4 class="fw-bold mb-0 text-success">
                                                {{ $riwayat->where('status_kelulusan', 'lulus')->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-success bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-award text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning bg-opacity-10 border-warning">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 text-warning">Sertifikat</h6>
                                            <h4 class="fw-bold mb-0 text-warning">
                                                {{ $riwayat->where('sertifikat_url', '!=', null)->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-file-earmark-medical text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info bg-opacity-10 border-info">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 text-info">Total Investasi</h6>
                                            <h4 class="fw-bold mb-0 text-info">
                                                Rp {{ number_format($riwayat->sum('total_bayar'), 0, ',', '.') }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-currency-dollar text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline View -->
                    <div class="card mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Timeline Perjalanan Belajar</h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                @foreach($riwayat as $item)
                                <div class="timeline-item">
                                    <div class="card history-card">
                                        <div class="card-body">
                                            <!-- Price Tag -->
                                            <div class="d-flex justify-content-end mb-2">
                                                <span class="price-tag">
                                                    <i class="bi bi-currency-dollar me-1"></i>
                                                    Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h6 class="fw-bold mb-1">{{ $item->kelas->nama_kelas ?? 'N/A' }}</h6>
                                                    <p class="text-muted mb-2">
                                                        {{ $item->kelas->jenisKursus->nama ?? '' }} • 
                                                        {{ $item->kelas->teacher->name ?? 'N/A' }}
                                                    </p>
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span class="badge bg-{{ $item->status_kelulusan == 'lulus' ? 'success' : 'danger' }} bg-opacity-10 text-{{ $item->status_kelulusan == 'lulus' ? 'success' : 'danger' }} me-2">
                                                            {{ ucfirst($item->status_kelulusan) }}
                                                        </span>
                                                        <small class="text-muted me-3">
                                                            <i class="bi bi-calendar me-1"></i>
                                                            {{ $item->kelas->tanggal_mulai ? date('M Y', strtotime($item->kelas->tanggal_mulai)) : '' }}
                                                        </small>
                                                        <small class="text-muted">
                                                            <i class="bi bi-clock me-1"></i>
                                                            {{ $item->kelas->jenisKursus->durasi_jam ?? 0 }} jam
                                                        </small>
                                                    </div>
                                                    <div class="row g-2">
                                                        <div class="col-auto">
                                                            <small class="text-muted">Nilai Akhir</small>
                                                            <div class="fw-bold @if($item->nilai_akhir >= 75) text-success @elseif($item->nilai_akhir >= 60) text-warning @else text-danger @endif">
                                                                {{ $item->nilai_akhir ?? '-' }}
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <small class="text-muted">Kehadiran</small>
                                                            <div class="fw-bold">{{ $item->persentase_kehadiran ?? 0 }}%</div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <small class="text-muted">Status Bayar</small>
                                                            <div>
                                                                @if($item->status_pembayaran == 'lunas')
                                                                <span class="badge bg-success">Lunas</span>
                                                                @else
                                                                <span class="badge bg-warning">{{ ucfirst($item->status_pembayaran) }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <div class="mb-2">
                                                        @if($item->sertifikat_url)
                                                        <button class="btn btn-sm certificate-badge">
                                                            <i class="bi bi-award me-1"></i> Sertifikat Tersedia
                                                        </button>
                                                        @else
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                            Belum Ada Sertifikat
                                                        </span>
                                                        @endif
                                                    </div>
                                                    <div class="btn-group">
                                                        @if($item->sertifikat_url)
                                                        <a href="{{ $item->sertifikat_url }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                            <i class="bi bi-download me-1"></i> Download
                                                        </a>
                                                        @endif
                                                        <button class="btn btn-sm btn-outline-purple">
                                                            <i class="bi bi-eye me-1"></i> Detail
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Certificates Section -->
                    @if($riwayat->where('sertifikat_url', '!=', null)->count() > 0)
                    <div class="card">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="bi bi-award me-2"></i> Sertifikat Saya</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($riwayat->where('sertifikat_url', '!=', null) as $item)
                                <div class="col-md-4 mb-4">
                                    <div class="card border">
                                        <div class="card-body text-center">
                                            <div class="mb-3">
                                                <i class="bi bi-award-fill text-warning" style="font-size: 2.5rem;"></i>
                                            </div>
                                            <h6 class="fw-bold mb-2">{{ $item->kelas->nama_kelas ?? 'N/A' }}</h6>
                                            <p class="text-muted small mb-3">
                                                {{ $item->kelas->jenisKursus->nama ?? '' }}
                                            </p>
                                            <div class="mb-2">
                                                <small class="text-muted">Biaya Kursus</small>
                                                <div class="fw-bold text-primary">
                                                    Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <small class="text-muted d-block">Tanggal Selesai</small>
                                                <div class="fw-medium">
                                                    {{ $item->updated_at->format('d F Y') }}
                                                </div>
                                            </div>
                                            <a href="{{ $item->sertifikat_url }}" target="_blank" class="btn btn-sm btn-outline-warning w-100">
                                                <i class="bi bi-download me-1"></i> Download Sertifikat
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Summary Section -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Ringkasan Perjalanan Belajar</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between px-0">
                                            <span>Total Kelas Diikuti:</span>
                                            <strong>{{ $riwayat->count() }}</strong>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between px-0">
                                            <span>Total Investasi Pendidikan:</span>
                                            <strong class="text-primary">Rp {{ number_format($riwayat->sum('total_bayar'), 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between px-0">
                                            <span>Rata-rata Nilai:</span>
                                            <strong class="text-success">{{ number_format($riwayat->avg('nilai_akhir') ?? 0, 1) }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between px-0">
                                            <span>Rata-rata Kehadiran:</span>
                                            <strong class="text-warning">{{ number_format($riwayat->avg('persentase_kehadiran') ?? 0, 1) }}%</strong>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between px-0">
                                            <span>Kelas Lulus:</span>
                                            <strong class="text-success">{{ $riwayat->where('status_kelulusan', 'lulus')->count() }}</strong>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between px-0">
                                            <span>Sertifikat Diperoleh:</span>
                                            <strong class="text-warning">{{ $riwayat->where('sertifikat_url', '!=', null)->count() }}</strong>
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
            // Certificate download tracking
            const downloadButtons = document.querySelectorAll('a[target="_blank"]');
            downloadButtons.forEach(button => {
                button.addEventListener('click', function() {
                    console.log('Certificate downloaded:', this.href);
                });
            });
        });
    </script>
</body>
</html>