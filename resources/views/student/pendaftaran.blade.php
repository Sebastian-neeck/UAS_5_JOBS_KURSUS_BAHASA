<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Saya - Student</title>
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
        
        .payment-card {
            background: linear-gradient(135deg, #7209b7 0%, #560bad 100%);
            color: white;
            border: none;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #e9ecef;
            z-index: 1;
        }
        
        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            border: 2px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            color: #6c757d;
        }
        
        .step.active .step-circle {
            background-color: #7209b7;
            border-color: #7209b7;
            color: white;
        }
        
        .step.completed .step-circle {
            background-color: #06d6a0;
            border-color: #06d6a0;
            color: white;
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
        
        .payment-info-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #7209b7;
        }
        
        .payment-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        /* Status color classes */
        .bg-menunggu-verifikasi {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }
        
        .bg-ditolak {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .bg-expired {
            background-color: rgba(108, 117, 125, 0.1);
            color: #6c757d;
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
                            <a class="nav-link active" href="{{ route('student.pendaftaran') }}">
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

                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-clipboard-check me-2"></i> Pendaftaran Saya</h4>
                            <p class="text-muted mb-0">Pantau status pendaftaran dan pembayaran Anda</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-purple bg-opacity-10 text-purple px-3 py-2 me-3">
                                <i class="bi bi-clipboard-data me-1"></i> Total: {{ $pendaftaran->count() }} Pendaftaran
                            </span>
                            <a href="{{ route('student.daftar-kelas') }}" class="btn btn-purple me-2">
                                <i class="bi bi-plus-circle me-1"></i> Daftar Kelas Baru
                            </a>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-purple">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <!-- Progress Steps -->
                    @php
                        // Hitung status untuk progress bar
                        $pendingCount = $pendaftaran->where('status_pembayaran', 'pending')->count();
                        $menungguVerifikasiCount = $pendaftaran->where('status_pembayaran', 'menunggu_verifikasi')->count();
                        $lunasCount = $pendaftaran->where('status_pembayaran', 'lunas')->count();
                        $totalCount = $pendaftaran->count();
                    @endphp
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Status Pendaftaran</h6>
                            <div class="step-indicator">
                                @php
                                    $steps = ['Daftar', 'Upload Bukti', 'Verifikasi', 'Aktif'];
                                    $currentStep = $pendingCount > 0 ? 1 : 
                                                  ($menungguVerifikasiCount > 0 ? 2 : 
                                                  ($lunasCount > 0 ? 4 : 1));
                                @endphp
                                @foreach($steps as $index => $step)
                                <div class="step @if($index < $currentStep) completed @elseif($index == $currentStep - 1) active @endif">
                                    <div class="step-circle">
                                        @if($index < $currentStep - 1)
                                        <i class="bi bi-check"></i>
                                        @else
                                        {{ $index + 1 }}
                                        @endif
                                    </div>
                                    <div class="step-label">{{ $step }}</div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Payment Status Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card payment-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0">Lunas</h6>
                                            <h4 class="fw-bold mb-0 text-white">
                                                {{ $lunasCount }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-check-circle-fill text-white"></i>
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
                                            <h6 class="mb-0 text-warning">Pending</h6>
                                            <h4 class="fw-bold mb-0 text-warning">
                                                {{ $pendingCount }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-clock text-warning"></i>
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
                                            <h6 class="mb-0 text-info">Menunggu Verifikasi</h6>
                                            <h4 class="fw-bold mb-0 text-info">
                                                {{ $menungguVerifikasiCount }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-hourglass-split text-info"></i>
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
                                            <h6 class="mb-0 text-danger">Ditolak/Gagal</h6>
                                            <h4 class="fw-bold mb-0 text-danger">
                                                {{ $pendaftaran->whereIn('status_pembayaran', ['ditolak', 'gagal'])->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-danger bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-x-circle text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pendaftaran Table -->
                    <div class="card">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Riwayat Pendaftaran</h5>
                                <div class="d-flex">
                                    <div class="input-group me-2" style="width: 250px;">
                                        <span class="input-group-text bg-transparent border-end-0">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari kelas...">
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-purple dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-filter me-1"></i> Filter Status
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="filterTable('all')">Semua</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterTable('pending')">Pending</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterTable('menunggu_verifikasi')">Menunggu Verifikasi</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterTable('lunas')">Lunas</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterTable('ditolak')">Ditolak</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterTable('gagal')">Gagal</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @if($pendaftaran->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Kode</th>
                                            <th>Kelas</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Total Bayar</th>
                                            <th>Status</th>
                                            <th>Metode</th>
                                            <th class="text-end pe-4">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pendaftaranTable">
                                        @foreach($pendaftaran as $item)
                                        @php
                                            // STATUS COLORS & LABELS UPDATE
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'menunggu_verifikasi' => 'info',
                                                'lunas' => 'success',
                                                'ditolak' => 'danger',
                                                'gagal' => 'danger',
                                                'expired' => 'secondary'
                                            ];
                                            
                                            $statusIcons = [
                                                'pending' => 'clock',
                                                'menunggu_verifikasi' => 'hourglass-split',
                                                'lunas' => 'check-circle',
                                                'ditolak' => 'x-circle',
                                                'gagal' => 'x-circle',
                                                'expired' => 'clock-history'
                                            ];
                                            
                                            $statusLabels = [
                                                'pending' => 'Pending',
                                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                'lunas' => 'Lunas',
                                                'ditolak' => 'Ditolak',
                                                'gagal' => 'Gagal',
                                                'expired' => 'Expired'
                                            ];
                                            
                                            $statusColor = $statusColors[$item->status_pembayaran] ?? 'secondary';
                                            $statusIcon = $statusIcons[$item->status_pembayaran] ?? 'circle';
                                            $statusLabel = $statusLabels[$item->status_pembayaran] ?? ucfirst($item->status_pembayaran);
                                        @endphp
                                        <tr data-status="{{ $item->status_pembayaran }}" data-kelas="{{ strtolower($item->kelas->nama_kelas ?? '') }}">
                                            <td class="ps-4">
                                                <span class="fw-bold text-purple">{{ $item->kode_pendaftaran }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-medium">{{ $item->kelas->nama_kelas ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $item->kelas->jenisKursus->nama ?? '' }}</small>
                                            </td>
                                            <td>
                                                <div class="fw-medium">{{ $item->tanggal_daftar ? date('d/m/Y', strtotime($item->tanggal_daftar)) : 'N/A' }}</div>
                                                <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                            </td>
                                            <td class="fw-bold text-primary">
                                                Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <span class="status-badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }}">
                                                    <i class="bi bi-{{ $statusIcon }} me-1"></i>
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($item->metode_pembayaran)
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                    {{ $item->metode_pembayaran }}
                                                </span>
                                                @else
                                                <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                @if($item->status_pembayaran == 'pending' && !$item->metode_pembayaran)
                                                <button type="button" class="btn btn-sm btn-purple" data-bs-toggle="modal" data-bs-target="#uploadBuktiModal{{ $item->id }}">
                                                    <i class="bi bi-upload me-1"></i> Upload Bukti
                                                </button>
                                                @elseif($item->status_pembayaran == 'menunggu_verifikasi')
                                                <button class="btn btn-sm btn-info" disabled>
                                                    <i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi
                                                </button>
                                                @elseif($item->status_pembayaran == 'lunas')
                                                <button class="btn btn-sm btn-success" disabled>
                                                    <i class="bi bi-check-circle me-1"></i> Lunas
                                                </button>
                                                @elseif($item->status_pembayaran == 'ditolak')
                                                <button class="btn btn-sm btn-danger" disabled>
                                                    <i class="bi bi-x-circle me-1"></i> Ditolak
                                                </button>
                                                @elseif($item->status_pembayaran == 'gagal')
                                                <button class="btn btn-sm btn-danger" disabled>
                                                    <i class="bi bi-x-circle me-1"></i> Gagal
                                                </button>
                                                @elseif($item->status_pembayaran == 'expired')
                                                <button class="btn btn-sm btn-secondary" disabled>
                                                    <i class="bi bi-clock-history me-1"></i> Expired
                                                </button>
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Modal Upload Bukti Pembayaran -->
                                        <div class="modal fade" id="uploadBuktiModal{{ $item->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"><i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('student.upload-bukti', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <!-- Informasi Kelas -->
                                                            <div class="payment-info-box">
                                                                <h6><i class="bi bi-info-circle me-2"></i>Informasi Kelas</h6>
                                                                <div class="payment-detail">
                                                                    <span>Kelas:</span>
                                                                    <strong>{{ $item->kelas->nama_kelas ?? 'N/A' }}</strong>
                                                                </div>
                                                                <div class="payment-detail">
                                                                    <span>Kode Pendaftaran:</span>
                                                                    <strong class="text-purple">{{ $item->kode_pendaftaran }}</strong>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Informasi Pembayaran -->
                                                            <div class="payment-info-box">
                                                                <h6><i class="bi bi-currency-dollar me-2"></i>Informasi Pembayaran</h6>
                                                                <div class="payment-detail">
                                                                    <span>Total Bayar:</span>
                                                                    <strong class="h5 text-primary">
                                                                        Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                                                    </strong>
                                                                </div>
                                                                <div class="payment-detail">
                                                                    <span>Informasi Rekening:</span>
                                                                    <strong>{{ $item->kelas->payment_account ?? 'Lihat informasi di detail kelas' }}</strong>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Form Upload -->
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Metode Pembayaran *</label>
                                                                    <select name="metode_pembayaran" class="form-select" required>
                                                                        <option value="">Pilih Metode</option>
                                                                        <option value="Transfer Bank">Transfer Bank</option>
                                                                        <option value="E-Wallet">E-Wallet (OVO, Gopay, Dana)</option>
                                                                        <option value="Kartu Kredit">Kartu Kredit</option>
                                                                        <option value="QRIS">QRIS</option>
                                                                        <option value="Lainnya">Lainnya</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Tanggal Bayar *</label>
                                                                    <input type="date" name="tanggal_bayar" class="form-control" value="{{ date('Y-m-d') }}" required>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label class="form-label">Bukti Pembayaran (Gambar) *</label>
                                                                    <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                                                                    <small class="text-muted">Format: JPG, PNG. Max: 2MB</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-purple">
                                                                <i class="bi bi-upload me-1"></i> Upload Bukti
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-clipboard-x text-muted" style="font-size: 3.5rem;"></i>
                                </div>
                                <h5 class="text-muted mb-2">Belum ada riwayat pendaftaran</h5>
                                <p class="text-muted mb-4">Anda belum melakukan pendaftaran kelas.</p>
                                <a href="{{ route('student.daftar-kelas') }}" class="btn btn-purple">
                                    <i class="bi bi-plus-circle me-1"></i> Daftar Kelas Sekarang
                                </a>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer bg-white border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    Menampilkan {{ $pendaftaran->count() }} pendaftaran
                                </small>
                                <div>
                                    @if($pendingCount > 0)
                                    <span class="badge bg-warning me-2">
                                        {{ $pendingCount }} Pending
                                    </span>
                                    @endif
                                    @if($menungguVerifikasiCount > 0)
                                    <span class="badge bg-info me-2">
                                        {{ $menungguVerifikasiCount }} Menunggu Verifikasi
                                    </span>
                                    @endif
                                    @if($lunasCount > 0)
                                    <span class="badge bg-success">
                                        {{ $lunasCount }} Lunas
                                    </span>
                                    @endif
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
            // Set tanggal bayar ke hari ini untuk semua modal
            document.querySelectorAll('input[name="tanggal_bayar"]').forEach(input => {
                if (!input.value) {
                    const today = new Date().toISOString().split('T')[0];
                    input.value = today;
                }
            });

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('#pendaftaranTable tr');
                    
                    rows.forEach(row => {
                        const kelas = row.getAttribute('data-kelas') || '';
                        const code = row.querySelector('.text-purple').textContent.toLowerCase();
                        
                        if (kelas.includes(searchTerm) || code.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            // Alert auto dismiss
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    setTimeout(() => bsAlert.close(), 5000);
                });
            }, 3000);
        });

        // Filter table by status
        function filterTable(status) {
            const rows = document.querySelectorAll('#pendaftaranTable tr');
            
            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                
                if (status === 'all' || rowStatus === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>