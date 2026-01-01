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
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Status Pendaftaran Terbaru</h6>
                            <div class="step-indicator">
                                @php
                                    $steps = ['Daftar', 'Pembayaran', 'Verifikasi', 'Aktif'];
                                    $currentStep = 2; // Example: Pembayaran step
                                @endphp
                                @foreach($steps as $index => $step)
                                <div class="step @if($index < $currentStep) completed @elseif($index == $currentStep) active @endif">
                                    <div class="step-circle">
                                        @if($index < $currentStep)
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
                                                {{ $pendaftaran->where('status_pembayaran', 'lunas')->count() }}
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
                                                {{ $pendaftaran->where('status_pembayaran', 'pending')->count() }}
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
                                            <h6 class="mb-0 text-info">Belum Bayar</h6>
                                            <h4 class="fw-bold mb-0 text-info">
                                                {{ $pendaftaran->where('status_pembayaran', 'belum_bayar')->count() }}
                                            </h4>
                                        </div>
                                        <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-cash-stack text-info"></i>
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
                                            <h6 class="mb-0 text-danger">Dibatalkan</h6>
                                            <h4 class="fw-bold mb-0 text-danger">
                                                {{ $pendaftaran->where('status_pembayaran', 'dibatalkan')->count() }}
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
                                        <input type="text" class="form-control border-start-0" placeholder="Cari pendaftaran...">
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-purple dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-filter me-1"></i> Filter Status
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#">Semua</a></li>
                                            <li><a class="dropdown-item" href="#">Lunas</a></li>
                                            <li><a class="dropdown-item" href="#">Pending</a></li>
                                            <li><a class="dropdown-item" href="#">Belum Bayar</a></li>
                                            <li><a class="dropdown-item" href="#">Dibatalkan</a></li>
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
                                    <tbody>
                                        @foreach($pendaftaran as $item)
                                        @php
                                            $statusColors = [
                                                'lunas' => 'success',
                                                'pending' => 'warning',
                                                'belum_bayar' => 'info',
                                                'dibatalkan' => 'danger'
                                            ];
                                            $statusIcons = [
                                                'lunas' => 'check-circle',
                                                'pending' => 'clock',
                                                'belum_bayar' => 'cash-stack',
                                                'dibatalkan' => 'x-circle'
                                            ];
                                        @endphp
                                        <tr>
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
                                            <td class="fw-bold">
                                                Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <span class="status-badge bg-{{ $statusColors[$item->status_pembayaran] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$item->status_pembayaran] ?? 'secondary' }}">
                                                    <i class="bi bi-{{ $statusIcons[$item->status_pembayaran] ?? 'circle' }} me-1"></i>
                                                    {{ ucfirst($item->status_pembayaran) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                    {{ $item->metode_pembayaran ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-purple" data-bs-toggle="tooltip" title="Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    @if($item->status_pembayaran == 'belum_bayar' || $item->status_pembayaran == 'pending')
                                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#bayarModal{{ $item->id }}" title="Bayar">
                                                        <i class="bi bi-credit-card"></i>
                                                    </button>
                                                    @endif
                                                    @if($item->status_pembayaran == 'pending')
                                                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Upload Bukti">
                                                        <i class="bi bi-upload"></i>
                                                    </button>
                                                    @endif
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
                                <nav aria-label="Page navigation">
                                    <ul class="pagination pagination-sm mb-0">
                                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran -->
    @foreach($pendaftaran->whereIn('status_pembayaran', ['belum_bayar', 'pending']) as $item)
    <div class="modal fade" id="bayarModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-credit-card me-2"></i>Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">Detail Tagihan</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Kode Pendaftaran</td>
                                            <td class="fw-bold">{{ $item->kode_pendaftaran }}</td>
                                        </tr>
                                        <tr>
                                            <td>Kelas</td>
                                            <td>{{ $item->kelas->nama_kelas }}</td>
                                        </tr>
                                        <tr>
                                            <td>Total Bayar</td>
                                            <td class="fw-bold text-primary">
                                                Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Batas Waktu</td>
                                            <td>
                                                @php
                                                    $dueDate = date('d/m/Y', strtotime('+2 days', strtotime($item->created_at)));
                                                @endphp
                                                <span class="fw-bold">{{ $dueDate }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">Metode Pembayaran</h6>
                                    <div class="list-group">
                                        <label class="list-group-item">
                                            <input class="form-check-input me-2" type="radio" name="paymentMethod{{ $item->id }}" value="transfer">
                                            Transfer Bank
                                            <small class="d-block text-muted">Transfer ke rekening BCA, BRI, atau Mandiri</small>
                                        </label>
                                        <label class="list-group-item">
                                            <input class="form-check-input me-2" type="radio" name="paymentMethod{{ $item->id }}" value="virtual_account">
                                            Virtual Account
                                            <small class="d-block text-muted">Bayar via VA bank pilihan Anda</small>
                                        </label>
                                        <label class="list-group-item">
                                            <input class="form-check-input me-2" type="radio" name="paymentMethod{{ $item->id }}" value="credit_card">
                                            Kartu Kredit
                                            <small class="d-block text-muted">Visa, Mastercard, atau JCB</small>
                                        </label>
                                        <label class="list-group-item">
                                            <input class="form-check-input me-2" type="radio" name="paymentMethod{{ $item->id }}" value="qris">
                                            QRIS
                                            <small class="d-block text-muted">Scan QR code untuk pembayaran</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label class="form-label">Upload Bukti Pembayaran (jika sudah transfer)</label>
                        <input type="file" class="form-control" accept="image/*,.pdf">
                        <small class="text-muted">Format: JPG, PNG, PDF (maks. 2MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-purple" onclick="processPayment({{ $item->id }})">
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function processPayment(id) {
            const radioName = 'paymentMethod' + id;
            const selectedMethod = document.querySelector('input[name="' + radioName + '"]:checked');
            
            if (!selectedMethod) {
                alert('Silakan pilih metode pembayaran terlebih dahulu.');
                return;
            }
            
            alert('Pembayaran sedang diproses...');
            // Simulate payment processing
            setTimeout(() => {
                alert('Pembayaran berhasil! Status akan diperbarui dalam beberapa menit.');
                window.location.reload();
            }, 1000);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
            
            // Search functionality
            const searchInput = document.querySelector('input[placeholder="Cari pendaftaran..."]');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const code = row.querySelector('.text-purple').textContent.toLowerCase();
                        const kelas = row.querySelectorAll('.fw-medium')[1]?.textContent.toLowerCase() || '';
                        
                        if (code.includes(searchTerm) || kelas.includes(searchTerm)) {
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