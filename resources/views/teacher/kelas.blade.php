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
        
        .payment-info {
            background: linear-gradient(135deg, #06d6a0 0%, #0a9396 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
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
                            <a class="nav-link" href="{{ route('teacher.peserta.daftar') }}">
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
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger ms-2">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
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
                                            <h6 class="mb-0 text-primary">Pendapatan</h6>
                                            <h4 class="fw-bold mb-0 text-primary">
                                                Rp {{ number_format($kelas->sum('harga') * $kelas->sum('peserta_count'), 0, ',', '.') }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-cash-coin text-primary"></i>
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
                                'buka' => 'Buka Pendaftaran',
                                'berjalan' => 'Sedang Berjalan',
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
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editKelasModal{{ $item->id }}">
                                                        <i class="bi bi-pencil me-2"></i>Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $item->id }}">
                                                        <i class="bi bi-credit-card me-2"></i>Edit Pembayaran
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('teacher.peserta', $item->id) }}">
                                                        <i class="bi bi-people me-2"></i>Peserta
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('teacher.kelas.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bi bi-trash me-2"></i>Hapus
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <!-- Payment Info -->
                                    @if($item->harga > 0)
                                    <div class="payment-info mb-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-0">Harga Kelas</h6>
                                                <h4 class="fw-bold mb-0">Rp {{ number_format($item->harga, 0, ',', '.') }}</h4>
                                            </div>
                                            <div class="text-end">
                                                <small class="opacity-75">{{ $item->getPaymentMethodLabelAttribute() }}</small>
                                            </div>
                                        </div>
                                        @if($item->payment_account)
                                        <small class="opacity-75 d-block mt-2">{{ Str::limit($item->payment_account, 80) }}</small>
                                        @endif
                                    </div>
                                    @endif
                                    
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

                        <!-- Modal Edit Pembayaran -->
                        <div class="modal fade" id="paymentModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="bi bi-credit-card me-2"></i>Edit Informasi Pembayaran</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('teacher.kelas.update-payment', $item->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Harga Kelas *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" name="harga" class="form-control" value="{{ $item->harga }}" min="0" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Metode Pembayaran *</label>
                                                <select name="payment_method" class="form-select" required>
                                                    <option value="">Pilih Metode</option>
                                                    <option value="transfer" {{ $item->payment_method == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                                    <option value="e_wallet" {{ $item->payment_method == 'e_wallet' ? 'selected' : '' }}>E-Wallet (OVO, Gopay, Dana)</option>
                                                    <option value="qris" {{ $item->payment_method == 'qris' ? 'selected' : '' }}>QRIS</option>
                                                    <option value="cash" {{ $item->payment_method == 'cash' ? 'selected' : '' }}>Tunai</option>
                                                    <option value="lainnya" {{ $item->payment_method == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Rekening/Akun Pembayaran *</label>
                                                <textarea name="payment_account" class="form-control" rows="3" required>{{ $item->payment_account }}</textarea>
                                                <small class="text-muted">Contoh: BCA 1234567890 a.n John Doe</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Instruksi Pembayaran (Opsional)</label>
                                                <textarea name="payment_instructions" class="form-control" rows="2">{{ $item->payment_instructions }}</textarea>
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

    <!-- Modal Tambah Kelas -->
    <div class="modal fade" id="tambahKelasModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Buat Kelas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('teacher.kelas.create') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Kelas *</label>
                                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: Bahasa Inggris Pemula A" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kursus *</label>
                                <select name="jenis_kursus_id" class="form-select" required>
                                    <option value="">Pilih Jenis Kursus</option>
                                    @foreach($jenisKursus as $jenis)
                                    <option value="{{ $jenis->id }}">{{ $jenis->nama }} ({{ $jenis->level }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- SECTION PEMBAYARAN -->
                        <div class="card border-primary mb-3">
                            <div class="card-header bg-primary bg-opacity-10 text-primary">
                                <h6 class="mb-0"><i class="bi bi-credit-card me-2"></i>Informasi Pembayaran</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Harga Kelas *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="harga" class="form-control" placeholder="Contoh: 500000" min="0" required>
                                        </div>
                                        <small class="text-muted">Harga yang harus dibayar siswa</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Metode Pembayaran *</label>
                                        <select name="payment_method" class="form-select" required>
                                            <option value="">Pilih Metode</option>
                                            <option value="transfer">Transfer Bank</option>
                                            <option value="e_wallet">E-Wallet (OVO, Gopay, Dana)</option>
                                            <option value="qris">QRIS</option>
                                            <option value="cash">Tunai</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Rekening/Akun Pembayaran *</label>
                                    <textarea name="payment_account" class="form-control" rows="2" placeholder="Contoh: BCA 1234567890 a.n John Doe&#10;atau OVO 081234567890" required></textarea>
                                    <small class="text-muted">Isi dengan detail rekening/akun untuk pembayaran</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Instruksi Pembayaran (Opsional)</label>
                                    <textarea name="payment_instructions" class="form-control" rows="2" placeholder="Contoh: Transfer sebelum tanggal ...&#10;Tulis nama dan kelas di keterangan transfer"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Kelas</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi lengkap tentang kelas ini"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tanggal Mulai *</label>
                                <input type="date" name="tanggal_mulai" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kapasitas *</label>
                                <input type="number" name="kapasitas" class="form-control" placeholder="30" required min="1">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jadwal *</label>
                                <input type="time" name="jadwal" class="form-control" required>
                                <small class="text-muted">Pilih jam untuk kelas</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status *</label>
                                <select name="status" class="form-select" required>
                                    <option value="draft">Draft</option>
                                    <option value="buka" selected>Buka Pendaftaran</option>
                                    <option value="berjalan">Berjalan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Buat Kelas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set min date untuk tanggal mulai
            const today = new Date().toISOString().split('T')[0];
            const tanggalMulaiInput = document.querySelector('input[name="tanggal_mulai"]');
            if (tanggalMulaiInput) {
                tanggalMulaiInput.min = today;
            }
            
            // Auto set tanggal selesai 30 hari setelah tanggal mulai
            const tanggalSelesaiInput = document.querySelector('input[name="tanggal_selesai"]');
            
            if (tanggalMulaiInput && tanggalSelesaiInput) {
                tanggalMulaiInput.addEventListener('change', function() {
                    if (this.value) {
                        const startDate = new Date(this.value);
                        const endDate = new Date(startDate);
                        endDate.setDate(startDate.getDate() + 30); // 30 hari
                        tanggalSelesaiInput.value = endDate.toISOString().split('T')[0];
                        tanggalSelesaiInput.min = this.value;
                    }
                });
            }
            
            // Auto dismiss alerts
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    setTimeout(() => bsAlert.close(), 5000);
                });
            }, 3000);
        });
    </script>
</body>
</html>