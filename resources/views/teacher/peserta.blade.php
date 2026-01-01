<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peserta Kelas - Teacher</title>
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
        
        .table th {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-top: none;
        }
        
        .progress-sm {
            height: 6px;
        }
        
        .class-info-card {
            background: linear-gradient(135deg, #06d6a0 0%, #0a9396 100%);
            color: white;
            border: none;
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
                            <a class="nav-link" href="{{ route('teacher.kelas') }}">
                                <i class="bi bi-journal-text me-2"></i> Kelas Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('teacher.peserta') }}">
                                <i class="bi bi-people me-2"></i> Peserta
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
                        <a class="navbar-brand fw-bold text-success" href="{{ route('teacher.dashboard') }}">
                            <i class="bi bi-translate me-2"></i>Sistem Kursus Bahasa
                        </a>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success me-3">Teacher Panel</span>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <div class="container-fluid p-4">
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-people me-2"></i> Peserta Kelas</h4>
                            <p class="text-muted mb-0">Kelola dan pantau peserta kelas Anda</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 me-3">
                                <i class="bi bi-people me-1"></i> Total: {{ $peserta->count() }} Peserta
                            </span>
                            <a href="{{ route('teacher.kelas') }}" class="btn btn-outline-success">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas
                            </a>
                        </div>
                    </div>

                    <!-- Class Info Card -->
                    @if(isset($kelas))
                    <div class="card class-info-card mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="fw-bold mb-1">{{ $kelas->nama_kelas }}</h5>
                                    <p class="mb-0 opacity-75">{{ $kelas->deskripsi ?? '' }}</p>
                                    <div class="d-flex align-items-center mt-2">
                                        <span class="badge bg-white bg-opacity-25 me-3">
                                            <i class="bi bi-calendar me-1"></i>
                                            {{ $kelas->tanggal_mulai ? date('d/m/Y', strtotime($kelas->tanggal_mulai)) : '-' }}
                                        </span>
                                        <span class="badge bg-white bg-opacity-25 me-3">
                                            <i class="bi bi-clock me-1"></i>{{ $kelas->jadwal ?? '-' }}
                                        </span>
                                        <span class="badge bg-white bg-opacity-25">
                                            <i class="bi bi-person-badge me-1"></i>{{ $kelas->teacher->name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="text-white">
                                        <div class="fs-1 fw-bold">{{ $peserta->count() }}</div>
                                        <small>Peserta Terdaftar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Filter Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card bg-success bg-opacity-10 border-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0">Aktif</h6>
                                            <h4 class="fw-bold mb-0 text-success">
                                                {{ $peserta->where('status', 'aktif')->count() }}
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
                                            <h6 class="mb-0 text-warning">Lulus</h6>
                                            <h4 class="fw-bold mb-0 text-warning">
                                                {{ $peserta->where('status_kelulusan', 'lulus')->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-award text-warning"></i>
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
                                            <h6 class="mb-0 text-info">Kehadiran >80%</h6>
                                            <h4 class="fw-bold mb-0 text-info">
                                                {{ $peserta->where('persentase_kehadiran', '>', 80)->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-check2-square text-info"></i>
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
                                            <h6 class="mb-0 text-primary">Rata-rata Nilai</h6>
                                            <h4 class="fw-bold mb-0 text-primary">
                                                {{ number_format($peserta->avg('nilai_akhir') ?? 0, 1) }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-bar-chart text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peserta Table -->
                    <div class="card">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Daftar Peserta</h5>
                                <div class="d-flex">
                                    <div class="input-group me-2" style="width: 250px;">
                                        <span class="input-group-text bg-transparent border-end-0">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" placeholder="Cari peserta...">
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-filter me-1"></i> Filter
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#">Semua Peserta</a></li>
                                            <li><a class="dropdown-item" href="#">Aktif</a></li>
                                            <li><a class="dropdown-item" href="#">Lulus</a></li>
                                            <li><a class="dropdown-item" href="#">Tidak Lulus</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @if($peserta->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">No</th>
                                            <th>Nama Peserta</th>
                                            <th>Email</th>
                                            <th>Kehadiran</th>
                                            <th>Nilai Akhir</th>
                                            <th>Status</th>
                                            <th class="text-end pe-4">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($peserta as $index => $item)
                                        @php
                                            $statusColors = [
                                                'aktif' => 'success',
                                                'selesai' => 'info',
                                                'keluar' => 'danger'
                                            ];
                                            $kelulusanColors = [
                                                'lulus' => 'success',
                                                'tidak lulus' => 'danger',
                                                'proses' => 'warning'
                                            ];
                                            $kehadiranColor = $item->persentase_kehadiran >= 80 ? 'success' : ($item->persentase_kehadiran >= 60 ? 'warning' : 'danger');
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-medium">{{ $index + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                                        <i class="bi bi-person text-success"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-medium">{{ $item->student->name ?? 'N/A' }}</div>
                                                        <small class="text-muted">ID: {{ $item->student->id ?? '' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $item->student->email ?? 'N/A' }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 me-3">
                                                        <div class="progress progress-sm">
                                                            <div class="progress-bar bg-{{ $kehadiranColor }}" style="width: {{ $item->persentase_kehadiran }}%"></div>
                                                        </div>
                                                    </div>
                                                    <span class="fw-medium">{{ $item->persentase_kehadiran }}%</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold @if($item->nilai_akhir >= 75) text-success @elseif($item->nilai_akhir >= 60) text-warning @else text-danger @endif">
                                                    {{ $item->nilai_akhir ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="badge bg-{{ $statusColors[$item->status] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$item->status] ?? 'secondary' }}">
                                                        {{ ucfirst($item->status) }}
                                                    </span>
                                                    <span class="badge bg-{{ $kelulusanColors[$item->status_kelulusan] ?? 'secondary' }} bg-opacity-10 text-{{ $kelulusanColors[$item->status_kelulusan] ?? 'secondary' }}">
                                                        {{ ucfirst($item->status_kelulusan) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit Nilai">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Absensi">
                                                        <i class="bi bi-calendar-check"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-people text-muted" style="font-size: 3.5rem;"></i>
                                </div>
                                <h5 class="text-muted mb-2">Belum ada peserta</h5>
                                <p class="text-muted">Tidak ada peserta yang terdaftar di kelas ini.</p>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer bg-white border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    Menampilkan {{ $peserta->count() }} peserta
                                </small>
                                <div>
                                    <button class="btn btn-sm btn-outline-success me-2">
                                        <i class="bi bi-download me-1"></i> Export Data
                                    </button>
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#tambahNilaiModal">
                                        <i class="bi bi-plus-circle me-1"></i> Input Nilai
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Input Nilai -->
    <div class="modal fade" id="tambahNilaiModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Input Nilai Peserta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Pilih Peserta</label>
                            <select class="form-select">
                                <option value="">Pilih Peserta</option>
                                @foreach($peserta as $item)
                                <option value="{{ $item->id }}">{{ $item->student->name ?? 'N/A' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nilai Tugas</label>
                                <input type="number" class="form-control" min="0" max="100" placeholder="0-100">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nilai Ujian</label>
                                <input type="number" class="form-control" min="0" max="100" placeholder="0-100">
                            </div>
                        </div>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Kehadiran (%)</label>
                            <input type="number" class="form-control" min="0" max="100" placeholder="0-100">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status Kelulusan</label>
                            <select class="form-select">
                                <option value="proses">Proses</option>
                                <option value="lulus">Lulus</option>
                                <option value="tidak lulus">Tidak Lulus</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success">Simpan Nilai</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
            
            // Search functionality
            const searchInput = document.querySelector('input[placeholder="Cari peserta..."]');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const name = row.querySelectorAll('.fw-medium')[1]?.textContent.toLowerCase() || '';
                        const email = row.querySelectorAll('td')[2]?.textContent.toLowerCase() || '';
                        
                        if (name.includes(searchTerm) || email.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>