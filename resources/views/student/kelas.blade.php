<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas Saya - Student</title>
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
        
        .class-card {
            transition: transform 0.3s;
            border-left: 4px solid var(--primary-color);
            height: 100%;
        }
        
        .class-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .progress-card {
            background: linear-gradient(135deg, #7209b7 0%, #560bad 100%);
            color: white;
            border: none;
        }
        
        .badge-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .price-tag {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.85rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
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
                            <a class="nav-link active" href="{{ route('student.kelas') }}">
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
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-journal-text me-2"></i> Kelas Saya</h4>
                            <p class="text-muted mb-0">Lihat dan kelola kelas yang Anda ikuti</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-purple bg-opacity-10 text-purple px-3 py-2 me-3">
                                <i class="bi bi-journals me-1"></i> Total: {{ $pendaftaran->count() }} Kelas
                            </span>
                            <a href="{{ route('student.daftar-kelas') }}" class="btn btn-purple me-2">
                                <i class="bi bi-plus-circle me-1"></i> Daftar Kelas Baru
                            </a>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-purple">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    @if($pendaftaran->count() > 0)
                    @php
                        $lulus = $pendaftaran->where('status_kelulusan', 'lulus')->count();
                        $kehadiranAvg = $pendaftaran->avg('persentase_kehadiran') ?? 0;
                        $nilaiAvg = $pendaftaran->avg('nilai_akhir') ?? 0;
                        $aktif = $pendaftaran->whereIn('kelas.status', ['buka', 'berjalan'])->count();
                        $totalInvestasi = $pendaftaran->sum('total_bayar');
                    @endphp
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card progress-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 text-white">Sedang Berjalan</h6>
                                            <h4 class="fw-bold mb-0 text-white">{{ $aktif }}</h4>
                                        </div>
                                        <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-play-circle text-white"></i>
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
                                            <h6 class="mb-0 text-success">Lulus</h6>
                                            <h4 class="fw-bold mb-0 text-success">{{ $lulus }}</h4>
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
                                            <h6 class="mb-0 text-warning">Kehadiran</h6>
                                            <h4 class="fw-bold mb-0 text-warning">{{ round($kehadiranAvg) }}%</h4>
                                        </div>
                                        <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-calendar-check text-warning"></i>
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
                                            <h4 class="fw-bold mb-0 text-info">Rp {{ number_format($totalInvestasi, 0, ',', '.') }}</h4>
                                        </div>
                                        <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-currency-dollar text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Kelas Grid -->
                    @if($pendaftaran->count() > 0)
                    <div class="row">
                        @foreach($pendaftaran as $item)
                        @php
                            $statusColors = [
                                'buka' => 'success',
                                'berjalan' => 'success',
                                'selesai' => 'info',
                                'tutup' => 'secondary',
                                'draft' => 'warning'
                            ];
                            $kelulusanColors = [
                                'lulus' => 'success',
                                'tidak lulus' => 'danger',
                                'proses' => 'warning'
                            ];
                            $kehadiranColor = $item->persentase_kehadiran >= 80 ? 'success' : ($item->persentase_kehadiran >= 60 ? 'warning' : 'danger');
                            
                            // Informasi harga
                            $hargaKelas = $item->kelas->harga ?? $item->kelas->jenisKursus->harga ?? 0;
                            $hargaAsli = $item->kelas->jenisKursus->harga ?? 0;
                            $adaDiskon = $item->kelas->harga && $item->kelas->harga != $hargaAsli;
                        @endphp
                        <div class="col-xl-4 col-lg-6 mb-4">
                            <div class="card class-card h-100">
                                <!-- Price Tag -->
                                <div class="price-tag">
                                    Rp {{ number_format($hargaKelas, 0, ',', '.') }}
                                </div>
                                
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title fw-bold mb-1">{{ $item->kelas->nama_kelas ?? 'N/A' }}</h5>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-{{ $statusColors[$item->kelas->status] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$item->kelas->status] ?? 'secondary' }} me-2">
                                                    {{ ucfirst($item->kelas->status) }}
                                                </span>
                                                <span class="badge bg-{{ $kelulusanColors[$item->status_kelulusan] ?? 'secondary' }} bg-opacity-10 text-{{ $kelulusanColors[$item->status_kelulusan] ?? 'secondary' }}">
                                                    {{ ucfirst($item->status_kelulusan) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary border-0" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="{{ route('student.kelas.show', $item->kelas->id) }}"><i class="bi bi-eye me-2"></i>Detail Kelas</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-download me-2"></i>Download Materi</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Keluar Kelas</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <!-- Informasi Harga -->
                                    <div class="mb-3 p-3 bg-light rounded">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-muted">Biaya Kursus</small>
                                                <div class="h5 fw-bold text-primary mb-0">
                                                    Rp {{ number_format($hargaKelas, 0, ',', '.') }}
                                                </div>
                                                @if($adaDiskon)
                                                    <small class="text-muted">
                                                        <s>Rp {{ number_format($hargaAsli, 0, ',', '.') }}</s>
                                                        <span class="badge bg-success ms-1">Diskon!</span>
                                                    </small>
                                                @endif
                                            </div>
                                            <div>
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
                                    
                                    <p class="card-text text-muted mb-3">
                                        {{ $item->kelas->deskripsi ? Str::limit($item->kelas->deskripsi, 100) : 'Tidak ada deskripsi' }}
                                    </p>
                                    
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <div class="badge-circle bg-purple bg-opacity-10 text-purple me-2">
                                                    <i class="bi bi-person-badge"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Pengajar</small>
                                                    <div class="fw-medium">{{ $item->kelas->teacher->name ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <div class="badge-circle bg-primary bg-opacity-10 text-primary me-2">
                                                    <i class="bi bi-calendar"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Jadwal</small>
                                                    <div class="fw-medium">
                                                        @if($item->kelas->jadwal)
                                                            {{ date('H:i', strtotime($item->kelas->jadwal)) }}
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Progress Bars -->
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-muted">Kehadiran</small>
                                            <small class="fw-medium text-{{ $kehadiranColor }}">{{ $item->persentase_kehadiran }}%</small>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-{{ $kehadiranColor }}" style="width: {{ $item->persentase_kehadiran }}%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="text-center p-2 border rounded">
                                                <small class="text-muted d-block">Nilai Akhir</small>
                                                <div class="fw-bold fs-5 @if($item->nilai_akhir >= 75) text-success @elseif($item->nilai_akhir >= 60) text-warning @else text-danger @endif">
                                                    {{ $item->nilai_akhir ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center p-2 border rounded">
                                                <small class="text-muted d-block">Sertifikat</small>
                                                <div>
                                                    @if($item->status_kelulusan == 'lulus' && $item->sertifikat_url)
                                                    <span class="badge bg-success bg-opacity-10 text-success">
                                                        <i class="bi bi-award me-1"></i>Tersedia
                                                    </span>
                                                    @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                        Belum Tersedia
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-journal-x text-muted" style="font-size: 3.5rem;"></i>
                            </div>
                            <h5 class="text-muted mb-2">Belum ada kelas</h5>
                            <p class="text-muted mb-4">Anda belum terdaftar di kelas mana pun.</p>
                            <a href="{{ route('student.daftar-kelas') }}" class="btn btn-purple">
                                <i class="bi bi-plus-circle me-1"></i> Daftar Kelas Sekarang
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>