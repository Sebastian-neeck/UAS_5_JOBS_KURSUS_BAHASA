<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Students - Admin</title>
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
        
        .student-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            color: white;
            font-weight: bold;
            font-size: 1.25rem;
        }
        
        .status-badge {
            padding: 0.35em 0.85em;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.75rem;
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
                            <a class="nav-link active" href="{{ route('admin.students') }}">
                                <i class="bi bi-mortarboard me-2"></i> Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.kelas') }}">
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
                            <h4 class="fw-bold mb-1"><i class="bi bi-mortarboard me-2"></i> Manajemen Students</h4>
                            <p class="text-muted mb-0">Kelola data siswa dan pendaftaran mereka</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 me-3">
                                <i class="bi bi-people me-1"></i> Total: {{ $students->count() }} Students
                            </span>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <!-- Students Table -->
                    <div class="card">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Daftar Students</h5>
                                <div class="d-flex">
                                    <div class="input-group me-2" style="width: 250px;">
                                        <span class="input-group-text bg-transparent border-end-0">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" placeholder="Cari student...">
                                    </div>
                                    <button class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Student</th>
                                            <th>Kontak & Alamat</th>
                                            <th>Pendaftaran</th>
                                            <th>Status</th>
                                            <th>Bergabung</th>
                                            <th class="text-end pe-4">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($students as $student)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="student-avatar rounded-circle d-flex align-items-center justify-content-center me-3">
                                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold mb-0">{{ $student->name }}</h6>
                                                        <small class="text-muted">
                                                            <i class="bi bi-mortarboard me-1"></i>{{ $student->role }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-1">
                                                    <i class="bi bi-envelope me-2 text-primary"></i>
                                                    <small>{{ $student->email }}</small>
                                                </div>
                                                <div>
                                                    <i class="bi bi-telephone me-2 text-success"></i>
                                                    <small>{{ $student->phone ?? 'Belum diisi' }}</small>
                                                </div>
                                                @if($student->alamat)
                                                <div class="mt-1">
                                                    <small class="text-muted">{{ Str::limit($student->alamat, 30) }}</small>
                                                </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                                        <i class="bi bi-clipboard-check me-1"></i>
                                                        {{ $student->pendaftaran_count ?? 0 }} Kelas
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statusClass = $student->pendaftaran_count > 0 ? 'success' : 'warning';
                                                    $statusText = $student->pendaftaran_count > 0 ? 'Aktif' : 'Belum Aktif';
                                                @endphp
                                                <span class="status-badge bg-{{ $statusClass }} bg-opacity-10 text-{{ $statusClass }}">
                                                    <i class="bi bi-{{ $student->pendaftaran_count > 0 ? 'check-circle' : 'clock' }} me-1"></i>
                                                    {{ $statusText }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-medium">{{ $student->created_at->format('d M Y') }}</div>
                                                <small class="text-muted">{{ $student->created_at->diffForHumans() }}</small>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="if(confirm('Yakin ingin menghapus student {{ $student->name }}?')) {
                                                                document.getElementById('delete-form-{{ $student->id }}').submit();
                                                            }" data-bs-toggle="tooltip" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                    <form id="delete-form-{{ $student->id }}" 
                                                          action="{{ route('admin.users.delete', $student->id) }}" 
                                                          method="POST" class="d-none">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    Menampilkan {{ $students->count() }} dari {{ $students->count() }} students
                                </small>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination pagination-sm mb-0">
                                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card bg-primary bg-opacity-10 border-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">{{ $students->count() }}</h5>
                                            <small class="text-muted">Total Students</small>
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
                                            <i class="bi bi-clipboard-check"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">{{ $students->sum('pendaftaran_count') ?? 0 }}</h5>
                                            <small class="text-muted">Total Pendaftaran</small>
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
                                            <i class="bi bi-calendar-check"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">{{ $students->where('created_at', '>=', now()->subWeek())->count() }}</h5>
                                            <small class="text-muted">Minggu Ini</small>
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
                                            <i class="bi bi-graph-up"></i>
                                        </div>
                                        <div>
                                            @php
                                                $activeStudents = $students->where('pendaftaran_count', '>', 0)->count();
                                                $activePercentage = $students->count() > 0 ? round(($activeStudents / $students->count()) * 100) : 0;
                                            @endphp
                                            <h5 class="mb-0">{{ $activePercentage }}%</h5>
                                            <small class="text-muted">Students Aktif</small>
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
            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
            
            // Search functionality
            const searchInput = document.querySelector('input[placeholder="Cari student..."]');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const name = row.querySelector('h6').textContent.toLowerCase();
                        const email = row.querySelector('small').textContent.toLowerCase();
                        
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