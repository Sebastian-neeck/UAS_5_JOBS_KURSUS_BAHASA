<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kelas - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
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
        
        .progress {
            height: 8px;
            border-radius: 4px;
        }
        
        .class-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border-left: 4px solid;
        }
        
        .class-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Admin Sidebar -->
            <div class="sidebar">
                <div class="p-3">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-check-fill text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="mb-1 fw-bold">{{ Auth::user()->name }}</h6>
                        <small class="text-white-50">Administrator</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.teachers') }}">
                                <i class="bi bi-people me-2"></i> Teachers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.students') }}">
                                <i class="bi bi-mortarboard me-2"></i> Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.kelas') }}">
                                <i class="bi bi-journal-text me-2"></i> Kelas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.pendaftaran') }}">
                                <i class="bi bi-clipboard-check me-2"></i> Pendaftaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.jenis-kursus') }}">
                                <i class="bi bi-list-task me-2"></i> Jenis Kursus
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
                        <a class="navbar-brand fw-bold text-primary" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-translate me-2"></i>Sistem Kursus Bahasa
                        </a>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-primary me-3">Admin Panel</span>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <div class="container-fluid p-4">
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-journal-text me-2"></i> Manajemen Kelas</h4>
                            <p class="text-muted mb-0">Kelola semua kelas yang tersedia</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 me-3">
                                <i class="bi bi-journals me-1"></i> Total: {{ $kelas->count() }} Kelas
                            </span>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary active">Semua</button>
                                    <button type="button" class="btn btn-outline-primary">Buka</button>
                                    <button type="button" class="btn btn-outline-primary">Tutup</button>
                                    <button type="button" class="btn btn-outline-primary">Berjalan</button>
                                </div>
                                <div class="d-flex">
                                    <div class="input-group me-2" style="width: 250px;">
                                        <span class="input-group-text bg-transparent border-end-0">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" placeholder="Cari kelas...">
                                    </div>
                                    <button class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Kelas
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kelas Grid -->
                    <div class="row">
                        @foreach($kelas as $k)
                        @php
                            $percentage = $k->kapasitas > 0 ? round(($k->terisi / $k->kapasitas) * 100) : 0;
                            $statusColor = [
                                'buka' => 'success',
                                'tutup' => 'danger',
                                'berjalan' => 'primary',
                                'selesai' => 'secondary',
                                'aktif' => 'success',
                                'draft' => 'warning'
                            ][$k->status] ?? 'secondary';
                        @endphp
                        <div class="col-xl-4 col-lg-6 mb-4">
                            <div class="card class-card h-100" style="border-left-color: var(--bs-{{ $statusColor }});">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title fw-bold mb-1">{{ $k->nama_kelas }}</h5>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-{{ $statusColor }} me-2">{{ ucfirst($k->status) }}</span>
                                                <small class="text-muted">Kode: {{ $k->kode_kelas }}</small>
                                            </div>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary border-0" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-2"></i>Lihat Detail</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-trash me-2"></i>Hapus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person-badge text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted">Pengajar</small>
                                                <div class="fw-medium">{{ $k->teacher->name ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                <i class="bi bi-book text-success"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted">Jenis Kursus</small>
                                                <div class="fw-medium">{{ $k->jenisKursus->nama ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-muted">Kuota Peserta</small>
                                            <small class="fw-bold">{{ $k->terisi }}/{{ $k->kapasitas }} ({{ $percentage }}%)</small>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-{{ $percentage >= 80 ? 'danger' : ($percentage >= 50 ? 'warning' : 'success') }}" 
                                                 role="progressbar" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar-check text-primary me-2"></i>
                                                <div>
                                                    <small class="text-muted">Mulai</small>
                                                    <div class="fw-medium">{{ date('d M Y', strtotime($k->tanggal_mulai)) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar-x text-primary me-2"></i>
                                                <div>
                                                    <small class="text-muted">Selesai</small>
                                                    <div class="fw-medium">{{ date('d M Y', strtotime($k->tanggal_selesai)) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-clock text-muted me-1"></i>
                                            <small class="text-muted">
                                                @if($k->jadwal)
                                                    {{ \Carbon\Carbon::parse($k->jadwal)->format('H:i') }}
                                                @else
                                                    -
                                                @endif
                                            </small>
                                        </div>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Statistics -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card bg-primary bg-opacity-10 border-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="bi bi-journals"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">{{ $kelas->count() }}</h5>
                                            <small class="text-muted">Total Kelas</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success bg-opacity-10 border-success">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">{{ $kelas->sum('terisi') }}</h5>
                                            <small class="text-muted">Total Peserta</small>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning bg-opacity-10 border-warning">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">{{ $kelas->whereIn('status', ['aktif', 'berjalan'])->count() }}</h5>
                                        <small class="text-muted">Sedang Berjalan</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info bg-opacity-10 border-info">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <div>
                                        @php
                                            $openClasses = $kelas->whereIn('status', ['buka', 'aktif'])->count();
                                            $openPercentage = $kelas->count() > 0 ? round(($openClasses / $kelas->count()) * 100) : 0;
                                        @endphp
                                        <h5 class="mb-0">{{ $openPercentage }}%</h5>
                                        <small class="text-muted">Kelas Terbuka</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <li class="page-item disabled"><a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter functionality
        const filterButtons = document.querySelectorAll('.btn-group .btn');
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                filterButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.textContent.toLowerCase();
                const classCards = document.querySelectorAll('.class-card');
                
                classCards.forEach(card => {
                    if (filter === 'semua') {
                        card.style.display = '';
                    } else {
                        const status = card.querySelector('.badge').textContent.toLowerCase();
                        card.style.display = status.includes(filter) ? '' : 'none';
                    }
                });
            });
        });
        
        // Search functionality
        const searchInput = document.querySelector('input[placeholder="Cari kelas..."]');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const classCards = document.querySelectorAll('.class-card');
                
                classCards.forEach(card => {
                    const title = card.querySelector('.card-title').textContent.toLowerCase();
                    const teacher = card.querySelectorAll('.fw-medium')[0]?.textContent.toLowerCase() || '';
                    const code = card.querySelector('small.text-muted').textContent.toLowerCase();
                    
                    if (title.includes(searchTerm) || teacher.includes(searchTerm) || code.includes(searchTerm)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
</body>
</html>