<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas - Student</title>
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
        
        .available-class-card {
            transition: transform 0.3s;
            border-left: 4px solid #4cc9f0;
            height: 100%;
        }
        
        .available-class-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .badge-available {
            background-color: #4cc9f0;
            color: white;
        }
        
        .badge-full {
            background-color: #f94144;
            color: white;
        }
        
        .filter-card {
            background: linear-gradient(135deg, #7209b7 0%, #560bad 100%);
            color: white;
            border: none;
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
                            <a class="nav-link active" href="{{ route('student.daftar-kelas') }}">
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
                            <h4 class="fw-bold mb-1"><i class="bi bi-plus-circle me-2"></i> Daftar Kelas</h4>
                            <p class="text-muted mb-0">Pilih dan daftar kelas bahasa yang tersedia</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-purple bg-opacity-10 text-purple px-3 py-2 me-3">
                                <i class="bi bi-journals me-1"></i> Total: {{ $availableClasses->count() }} Kelas Tersedia
                            </span>
                            <a href="{{ route('student.kelas') }}" class="btn btn-outline-purple">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas Saya
                            </a>
                        </div>
                    </div>

                    <!-- Filter Section -->
                    <div class="card filter-card mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold text-white mb-3"><i class="bi bi-funnel me-2"></i> Filter Kelas</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <select class="form-select">
                                        <option value="">Semua Jenis Kursus</option>
                                        @foreach($jenisKursus as $jenis)
                                        <option value="{{ $jenis->id }}">{{ $jenis->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select">
                                        <option value="">Semua Level</option>
                                        <option value="Pemula">Pemula</option>
                                        <option value="Menengah">Menengah</option>
                                        <option value="Lanjutan">Lanjutan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select">
                                        <option value="">Semua Jadwal</option>
                                        <option value="pagi">Pagi</option>
                                        <option value="siang">Siang</option>
                                        <option value="malam">Malam</option>
                                        <option value="weekend">Weekend</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Available Classes Grid -->
                    @if($availableClasses->count() > 0)
                    <div class="row">
                        @foreach($availableClasses as $class)
                        @php
                            $levelColors = [
                                'Pemula' => 'success',
                                'Menengah' => 'warning',
                                'Lanjutan' => 'danger'
                            ];
                            $levelColor = $levelColors[$class->jenisKursus->level] ?? 'secondary';
                            
                            // Check if class is full
                            $currentStudents = $class->pendaftaran->count() ?? 0;
                            $isFull = $currentStudents >= $class->kapasitas;
                            $availableSeats = $class->kapasitas - $currentStudents;
                        @endphp
                        <div class="col-xl-4 col-lg-6 mb-4">
                            <div class="card available-class-card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title fw-bold mb-1">{{ $class->nama_kelas }}</h5>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-{{ $levelColor }} bg-opacity-10 text-{{ $levelColor }} me-2">
                                                    {{ $class->jenisKursus->level }}
                                                </span>
                                                @if($isFull)
                                                <span class="badge-full badge">Penuh</span>
                                                @else
                                                <span class="badge-available badge">
                                                    {{ $availableSeats }} Kursi Tersedia
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <h4 class="fw-bold text-primary mb-0">
                                                Rp {{ number_format($class->jenisKursus->harga, 0, ',', '.') }}
                                            </h4>
                                            <small class="text-muted">per kursus</small>
                                        </div>
                                    </div>
                                    
                                    <p class="card-text text-muted mb-3">
                                        {{ Str::limit($class->deskripsi, 120) }}
                                    </p>
                                    
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-person-badge text-primary me-2"></i>
                                                <div>
                                                    <small class="text-muted">Pengajar</small>
                                                    <div class="fw-medium">{{ $class->teacher->name ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar text-success me-2"></i>
                                                <div>
                                                    <small class="text-muted">Mulai</small>
                                                    <div class="fw-medium">
                                                        {{ $class->tanggal_mulai ? date('d/m/Y', strtotime($class->tanggal_mulai)) : '-' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-2 mb-4">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-clock text-warning me-2"></i>
                                                <div>
                                                    <small class="text-muted">Jadwal</small>
                                                    <div class="fw-medium">
                                                        @if($class->jadwal)
                                                            {{ \Carbon\Carbon::parse($class->jadwal)->format('H:i') }}
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-hourglass text-info me-2"></i>
                                                <div>
                                                    <small class="text-muted">Durasi</small>
                                                    <div class="fw-medium">{{ $class->jenisKursus->durasi_jam }} jam</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">Jenis Kursus</small>
                                            <div class="fw-bold">{{ $class->jenisKursus->nama }}</div>
                                        </div>
                                       @if($isFull)
                                             <button class="btn btn-outline-secondary" disabled>
                                                 <i class="bi bi-x-circle me-1"></i> Kelas Penuh
                                                 </button>
                                            @else
                                                <form action="{{ route('student.daftar', $class->id) }}" method="POST" class="d-inline">
                                            @csrf
                                                <button type="submit" class="btn btn-purple">
                                                <i class="bi bi-plus-circle me-1"></i> Daftar Sekarang
                                            </button>
                                         </form>
                                        @endif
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
                            <h5 class="text-muted mb-2">Tidak ada kelas tersedia</h5>
                            <p class="text-muted">Tidak ada kelas yang tersedia untuk pendaftaran saat ini.</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter functionality
            const filterSelects = document.querySelectorAll('.filter-card select');
            filterSelects.forEach(select => {
                select.addEventListener('change', function() {
                    // This would normally filter the classes via AJAX
                    console.log('Filter changed:', this.value);
                });
            });
        });
    </script>
</body>
</html>