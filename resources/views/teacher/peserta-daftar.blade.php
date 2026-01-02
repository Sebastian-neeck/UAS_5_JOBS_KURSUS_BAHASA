<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Peserta - Teacher</title>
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
        
        .status-badge {
            padding: 0.35em 0.85em;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
            background: transparent;
        }
        
        .payment-card {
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
                            <a class="nav-link active" href="{{ route('teacher.peserta.daftar') }}">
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

                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-people me-2"></i> Daftar Semua Peserta</h4>
                            <p class="text-muted mb-0">Kelola peserta dari semua kelas Anda</p>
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

                    <!-- Statistics Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card payment-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0">Lunas</h6>
                                            <h4 class="fw-bold mb-0 text-white">{{ $lunasCount }}</h4>
                                        </div>
                                        <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-check-circle text-white"></i>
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
                                            <h6 class="mb-0 text-warning">Menunggu Verifikasi</h6>
                                            <h4 class="fw-bold mb-0 text-warning">{{ $menungguVerifikasi }}</h4>
                                        </div>
                                        <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-clock text-warning"></i>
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
                                            <h6 class="mb-0 text-primary">Menunggu Bukti</h6>
                                            <h4 class="fw-bold mb-0 text-primary">{{ $pendingCount }}</h4>
                                        </div>
                                        <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-upload text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger bg-opacity-10 border-danger">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 text-danger">Ditolak</h6>
                                            <h4 class="fw-bold mb-0 text-danger">{{ $ditolakCount }}</h4>
                                        </div>
                                        <div class="rounded-circle bg-danger bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-x-circle text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs mb-4" id="statusTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                                Semua <span class="badge bg-secondary">{{ $peserta->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button">
                                Menunggu Bukti <span class="badge bg-warning">{{ $pendingCount }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="verification-tab" data-bs-toggle="tab" data-bs-target="#verification" type="button">
                                Menunggu Verifikasi <span class="badge bg-primary">{{ $menungguVerifikasi }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button">
                                Lunas <span class="badge bg-success">{{ $lunasCount }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejected" type="button">
                                Ditolak <span class="badge bg-danger">{{ $ditolakCount }}</span>
                            </button>
                        </li>
                    </ul>

                    <!-- Tabs Content -->
                    <div class="tab-content" id="statusTabContent">
                        <!-- Tab Semua -->
                        <div class="tab-pane fade show active" id="all" role="tabpanel">
                            @if($peserta->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Status Pembayaran</th>
                                            <th>Total Bayar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($peserta as $p)
                                        <tr>
                                            <td>
                                                <div class="fw-medium">{{ $p->student->name }}</div>
                                                <small class="text-muted">{{ $p->student->email }}</small>
                                            </td>
                                            <td>
                                                <div>{{ $p->kelas->nama_kelas }}</div>
                                                <small class="text-muted">{{ $p->kelas->jenisKursus->nama ?? 'N/A' }}</small>
                                            </td>
                                            <td>{{ $p->tanggal_daftar ? date('d/m/Y', strtotime($p->tanggal_daftar)) : '-' }}</td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'menunggu_bukti' => 'warning',
                                                        'menunggu_verifikasi' => 'primary',
                                                        'lunas' => 'success',
                                                        'ditolak' => 'danger'
                                                    ];
                                                    $statusLabels = [
                                                        'pending' => 'Pending',
                                                        'menunggu_bukti' => 'Menunggu Bukti',
                                                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                        'lunas' => 'Lunas',
                                                        'ditolak' => 'Ditolak'
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $statusColors[$p->status_pembayaran] ?? 'secondary' }}">
                                                    {{ $statusLabels[$p->status_pembayaran] ?? $p->status_pembayaran }}
                                                </span>
                                            </td>
                                            <td class="fw-bold">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                            <td>
                                                @if($p->bukti_transfer)
                                                    <button class="btn btn-sm btn-info" onclick="viewBuktiTransfer({{ $p->id }})">
                                                        <i class="bi bi-eye me-1"></i> Lihat Bukti
                                                    </button>
                                                @endif
                                                @if($p->status_pembayaran == 'menunggu_verifikasi')
                                                    <button class="btn btn-sm btn-success mt-1" onclick="openVerifikasiModal({{ $p->id }})">
                                                        <i class="bi bi-check-circle me-1"></i> Verifikasi
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i> Tidak ada data peserta.
                            </div>
                            @endif
                        </div>
                        
                        <!-- Tab Menunggu Bukti -->
                        <div class="tab-pane fade" id="pending" role="tabpanel">
                            @php
                                $pendingData = $peserta->whereIn('status_pembayaran', ['pending', 'menunggu_bukti']);
                            @endphp
                            @if($pendingData->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Total Bayar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingData as $p)
                                        <tr>
                                            <td>{{ $p->student->name }}</td>
                                            <td>{{ $p->kelas->nama_kelas }}</td>
                                            <td>{{ $p->tanggal_daftar ? date('d/m/Y', strtotime($p->tanggal_daftar)) : '-' }}</td>
                                            <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                            <td>
                                                @if($p->bukti_transfer)
                                                    <button class="btn btn-sm btn-info" onclick="viewBuktiTransfer({{ $p->id }})">
                                                        <i class="bi bi-eye me-1"></i> Lihat Bukti
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i> Tidak ada data menunggu bukti pembayaran.
                            </div>
                            @endif
                        </div>
                        
                        <!-- Tab Menunggu Verifikasi -->
                        <div class="tab-pane fade" id="verification" role="tabpanel">
                            @php
                                $verificationData = $peserta->where('status_pembayaran', 'menunggu_verifikasi');
                            @endphp
                            @if($verificationData->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Total Bayar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($verificationData as $p)
                                        <tr>
                                            <td>{{ $p->student->name }}</td>
                                            <td>{{ $p->kelas->nama_kelas }}</td>
                                            <td>{{ $p->tanggal_daftar ? date('d/m/Y', strtotime($p->tanggal_daftar)) : '-' }}</td>
                                            <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-info me-1" onclick="viewBuktiTransfer({{ $p->id }})">
                                                    <i class="bi bi-eye me-1"></i> Lihat Bukti
                                                </button>
                                                <button class="btn btn-sm btn-success" onclick="openVerifikasiModal({{ $p->id }})">
                                                    <i class="bi bi-check-circle me-1"></i> Verifikasi
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i> Tidak ada data menunggu verifikasi.
                            </div>
                            @endif
                        </div>
                        
                        <!-- Tab Lunas -->
                        <div class="tab-pane fade" id="approved" role="tabpanel">
                            @php
                                $approvedData = $peserta->where('status_pembayaran', 'lunas');
                            @endphp
                            @if($approvedData->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Tanggal Bayar</th>
                                            <th>Total Bayar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($approvedData as $p)
                                        <tr>
                                            <td>{{ $p->student->name }}</td>
                                            <td>{{ $p->kelas->nama_kelas }}</td>
                                            <td>{{ $p->tanggal_daftar ? date('d/m/Y', strtotime($p->tanggal_daftar)) : '-' }}</td>
                                            <td>{{ $p->tanggal_bayar ? date('d/m/Y', strtotime($p->tanggal_bayar)) : '-' }}</td>
                                            <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i> Tidak ada data pembayaran lunas.
                            </div>
                            @endif
                        </div>
                        
                        <!-- Tab Ditolak -->
                        <div class="tab-pane fade" id="rejected" role="tabpanel">
                            @php
                                $rejectedData = $peserta->where('status_pembayaran', 'ditolak');
                            @endphp
                            @if($rejectedData->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Alasan</th>
                                            <th>Total Bayar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($rejectedData as $p)
                                        <tr>
                                            <td>{{ $p->student->name }}</td>
                                            <td>{{ $p->kelas->nama_kelas }}</td>
                                            <td>{{ $p->tanggal_daftar ? date('d/m/Y', strtotime($p->tanggal_daftar)) : '-' }}</td>
                                            <td>{{ $p->catatan ?? '-' }}</td>
                                            <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i> Tidak ada data pembayaran ditolak.
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal View Bukti Transfer -->
    <div class="modal fade" id="viewBuktiModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-receipt me-2"></i>Bukti Transfer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="buktiModalBody">
                    <!-- Content akan diisi via JavaScript -->
                </div>
                <div class="modal-footer" id="buktiModalFooter">
                    <!-- Footer akan diisi via JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Verifikasi -->
    <div class="modal fade" id="verifikasiModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Verifikasi Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="verifikasiForm" method="POST">
                    @csrf
                    <input type="hidden" name="pendaftaran_id" id="pendaftaranId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Aksi</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="action" id="terima" value="terima" checked>
                                <label class="form-check-label text-success" for="terima">
                                    <i class="bi bi-check-circle me-1"></i> Terima Pembayaran
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="action" id="tolak" value="tolak">
                                <label class="form-check-label text-danger" for="tolak">
                                    <i class="bi bi-x-circle me-1"></i> Tolak Pembayaran
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="3" placeholder="Berikan catatan verifikasi..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentPendaftaranId = null;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // View Bukti Transfer
        function viewBuktiTransfer(pendaftaranId) {
            currentPendaftaranId = pendaftaranId;
            
            fetch(`/teacher/bukti-transfer/${pendaftaranId}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const modalBody = document.getElementById('buktiModalBody');
                    modalBody.innerHTML = `
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="fw-bold">Detail Pembayaran</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Nama Siswa</td>
                                                <td class="fw-bold">${data.data.nama_siswa}</td>
                                            </tr>
                                            <tr>
                                                <td>Kelas</td>
                                                <td>${data.data.kelas}</td>
                                            </tr>
                                            <tr>
                                                <td>Kode Pendaftaran</td>
                                                <td><span class="badge bg-info">${data.data.kode_pendaftaran}</span></td>
                                            </tr>
                                            <tr>
                                                <td>Jumlah Bayar</td>
                                                <td class="fw-bold text-success">${data.data.jumlah_bayar}</td>
                                            </tr>
                                            <tr>
                                                <td>Tanggal Bayar</td>
                                                <td>${data.data.tanggal_bayar}</td>
                                            </tr>
                                            <tr>
                                                <td>Status</td>
                                                <td>
                                                    <span class="badge bg-${data.data.status === 'lunas' ? 'success' : data.data.status === 'ditolak' ? 'danger' : 'warning'}">
                                                        ${data.data.status === 'menunggu_verifikasi' ? 'Menunggu Verifikasi' : data.data.status}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-3">Bukti Transfer</h6>
                                        <div class="text-center">
                                            ${data.image_url ? 
                                                `<img src="${data.image_url}" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 300px;">` : 
                                                '<div class="alert alert-warning">Tidak ada bukti transfer</div>'
                                            }
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    const modalFooter = document.getElementById('buktiModalFooter');
                    if (data.data.status === 'menunggu_verifikasi') {
                        modalFooter.innerHTML = `
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn btn-success" onclick="openVerifikasiModal(${pendaftaranId})">
                                <i class="bi bi-check-circle me-1"></i> Verifikasi
                            </button>
                        `;
                    } else {
                        modalFooter.innerHTML = `
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        `;
                    }
                    
                    new bootstrap.Modal(document.getElementById('viewBuktiModal')).show();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            });
        }
        
        // Open Verifikasi Modal
        function openVerifikasiModal(pendaftaranId) {
            currentPendaftaranId = pendaftaranId;
            document.getElementById('pendaftaranId').value = pendaftaranId;
            
            // Close bukti modal jika terbuka
            const buktiModal = bootstrap.Modal.getInstance(document.getElementById('viewBuktiModal'));
            if (buktiModal) {
                buktiModal.hide();
            }
            
            // Clear form
            document.getElementById('verifikasiForm').reset();
            document.getElementById('terima').checked = true;
            
            // Show verification modal
            new bootstrap.Modal(document.getElementById('verifikasiModal')).show();
        }
        
        // Handle form submission
        document.getElementById('verifikasiForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!currentPendaftaranId) {
                alert('Error: ID pendaftaran tidak ditemukan');
                return;
            }
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Memproses...';
            submitBtn.disabled = true;
            
            fetch(`/teacher/verifikasi-pembayaran/${currentPendaftaranId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Tutup modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('verifikasiModal'));
                    if (modal) modal.hide();
                    
                    // Tampilkan alert sukses
                    showAlert('success', data.message);
                    
                    // Refresh halaman setelah 2 detik
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    showAlert('danger', data.message);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'Terjadi kesalahan: ' + error.message);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Helper function untuk show alert
        function showAlert(type, message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                <i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.querySelector('.container-fluid.p-4').prepend(alertDiv);
            
            // Auto dismiss setelah 5 detik
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }, 5000);
        }
        
        // Auto dismiss alerts yang sudah ada
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                setTimeout(() => bsAlert.close(), 5000);
            });
        }, 3000);
    </script>
</body>
</html>