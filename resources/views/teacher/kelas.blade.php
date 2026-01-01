<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas Saya - Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #06d6a0;
            --secondary-color: #0a9396;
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
        
        .status-badge {
            padding: 0.35em 0.85em;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        
        /* Tambahan untuk form logout */
        .logout-form {
            margin: 0;
            padding: 0;
        }
        .logout-btn {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            width: 100%;
            text-align: left;
            padding: 0.75rem 1rem;
        }
        .logout-btn:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Teacher Sidebar -->
            <div class="sidebar">
                <div class="p-3">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-video3 text-success" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="mb-1 fw-bold">{{ Auth::user()->name }}</h6>
                        <small class="text-white-50">Teacher</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('teacher.dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('teacher.kelas') }}">
                                <i class="bi bi-journal-text me-2"></i> Kelas Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('teacher.peserta.*') ? 'active' : '' }}" href="{{ route('teacher.peserta.daftar') }}">
                                <i class="bi bi-people me-2"></i> Daftar Peserta
                            </a>
                        </li>
                        <hr class="my-2 opacity-25">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <!-- PERBAIKAN FORM LOGOUT -->
                            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                                @csrf
                                <button type="submit" class="logout-btn w-100 text-start rounded">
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
                        <a class="navbar-brand fw-bold text-success" href="{{ route('teacher.dashboard') }}">
                            <i class="bi bi-translate me-2"></i>Sistem Kursus Bahasa
                        </a>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success me-3">Teacher Panel</span>
                            <!-- Tambah logout button di navbar juga -->
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger ms-2">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>

                <!-- Content (SAMA SEPERTI SEBELUMNYA) -->
                <div class="container-fluid p-4">
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-journal-text me-2"></i> Kelas Saya</h4>
                            <p class="text-muted mb-0">Kelola kelas-kelas bahasa yang Anda ajar</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 me-3">
                                <i class="bi bi-journals me-1"></i> Total: {{ $kelas->count() }} Kelas
                            </span>
                            <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#tambahKelasModal">
                                <i class="bi bi-plus-circle me-1"></i> Buat Kelas
                            </button>
                            <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-success">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card bg-success bg-opacity-10 border-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0">Buka</h6>
                                            <h4 class="fw-bold mb-0 text-success">
                                                {{ $kelas->where('status', 'buka')->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-success bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-check-circle text-success"></i>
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
                                            <h6 class="mb-0 text-warning">Total Peserta</h6>
                                            <h4 class="fw-bold mb-0 text-warning">
                                                {{ $kelas->sum('peserta_count') ?? 0 }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-people text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-primary bg-opacity-10 border-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 text-primary">Draft</h6>
                                            <h4 class="fw-bold mb-0 text-primary">
                                                {{ $kelas->where('status', 'draft')->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-hourglass text-primary"></i>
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
                                            <h6 class="mb-0 text-info">Selesai</h6>
                                            <h4 class="fw-bold mb-0 text-info">
                                                {{ $kelas->where('status', 'selesai')->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-flag text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kelas Grid -->
                    @if($kelas->count() > 0)
                    <div class="row">
                        @foreach($kelas as $item)
                        @php
                            $statusColors = [
                                'buka' => 'success',
                                'berjalan' => 'success',
                                'draft' => 'warning',
                                'selesai' => 'info',
                                'tutup' => 'secondary'
                            ];
                            $statusIcons = [
                                'buka' => 'play-circle',
                                'berjalan' => 'play-circle',
                                'draft' => 'clock',
                                'selesai' => 'check-circle',
                                'tutup' => 'lock'
                            ];
                            $statusLabels = [
                                'buka' => 'Buka',
                                'berjalan' => 'Berjalan',
                                'draft' => 'Draft',
                                'selesai' => 'Selesai',
                                'tutup' => 'Tutup'
                            ];
                        @endphp
                        <div class="col-xl-4 col-lg-6 mb-4">
                            <div class="card class-card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title fw-bold mb-1">{{ $item->nama_kelas }}</h5>
                                            <div class="d-flex align-items-center">
                                                <span class="status-badge bg-{{ $statusColors[$item->status] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$item->status] ?? 'secondary' }}">
                                                    <i class="bi bi-{{ $statusIcons[$item->status] ?? 'circle' }} me-1"></i>
                                                    {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                                                </span>
                                                <small class="text-muted ms-2">
                                                    <i class="bi bi-people me-1"></i>{{ $item->peserta_count ?? 0 }}/{{ $item->kapasitas }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary border-0" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-2"></i>Detail</a></li>
                                                <li><a class="dropdown-item" href="{{ route('teacher.peserta', $item->id) }}"><i class="bi bi-people me-2"></i>Peserta</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-trash me-2"></i>Hapus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <p class="card-text text-muted mb-3">
                                        {{ $item->deskripsi ? Str::limit($item->deskripsi, 100) : 'Tidak ada deskripsi' }}
                                    </p>
                                    
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar text-primary me-2"></i>
                                                <div>
                                                    <small class="text-muted">Mulai</small>
                                                    <div class="fw-medium">
                                                        {{ $item->tanggal_mulai ? date('d/m/Y', strtotime($item->tanggal_mulai)) : '-' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-clock text-success me-2"></i>
                                                <div>
                                                    <small class="text-muted">Jadwal</small>
                                                    <div class="fw-medium">
                                                        @if($item->jadwal)
                                                            {{ \Carbon\Carbon::parse($item->jadwal)->format('H:i') }}
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">Jenis Kursus</small>
                                            <div class="fw-medium">{{ $item->jenisKursus->nama ?? 'N/A' }}</div>
                                        </div>
                                        <a href="{{ route('teacher.peserta', $item->id) }}" class="btn btn-sm btn-success">
                                            <i class="bi bi-people me-1"></i> Lihat Peserta
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-journal-x display-1 text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada kelas</h5>
                            <p class="text-muted mb-4">Anda belum membuat kelas apapun.</p>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahKelasModal">
                                <i class="bi bi-plus-circle me-1"></i> Buat Kelas Pertama
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kelas (SAMA) -->
    <div class="modal fade" id="tambahKelasModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Buat Kelas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('teacher.kelas.create') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: Bahasa Inggris Pemula A" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kursus</label>
                                <select name="jenis_kursus_id" class="form-select" required>
                                    <option value="">Pilih Jenis Kursus</option>
                                    @foreach($jenisKursus as $jenis)
                                    <option value="{{ $jenis->id }}">{{ $jenis->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi kelas"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kapasitas</label>
                                <input type="number" name="kapasitas" class="form-control" placeholder="30" required min="1">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jadwal</label>
                            <input type="time" name="jadwal" class="form-control" required>
                            <small class="text-muted">Pilih jam untuk kelas</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="draft">Draft</option>
                                <option value="buka">Buka</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Buat Kelas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const tanggalMulaiInput = document.querySelector('input[name="tanggal_mulai"]');
            if (tanggalMulaiInput) {
                tanggalMulaiInput.min = today;
            }
            
            const tanggalSelesaiInput = document.querySelector('input[name="tanggal_selesai"]');
            
            if (tanggalMulaiInput && tanggalSelesaiInput) {
                tanggalMulaiInput.addEventListener('change', function() {
                    if (this.value) {
                        const startDate = new Date(this.value);
                        const endDate = new Date(startDate);
                        endDate.setDate(startDate.getDate() + 60);
                        tanggalSelesaiInput.value = endDate.toISOString().split('T')[0];
                        tanggalSelesaiInput.min = this.value;
                    }
                });
            }
        });
    </script>
</body>
</html>