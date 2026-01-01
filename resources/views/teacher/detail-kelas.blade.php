<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - Student</title>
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
        
        .course-detail-card {
            border-left: 4px solid #7209b7;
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
                            <h4 class="fw-bold mb-1"><i class="bi bi-plus-circle me-2"></i> Detail Pendaftaran</h4>
                            <p class="text-muted mb-0">Konfirmasi pendaftaran kelas</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('student.daftar-kelas') }}" class="btn btn-outline-purple">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <!-- Course Details Card -->
                    <div class="card course-detail-card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="fw-bold mb-3">{{ $kelas->nama_kelas }}</h5>
                                    <p class="text-muted mb-4">{{ $kelas->deskripsi }}</p>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="rounded-circle bg-purple bg-opacity-10 text-purple d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person-badge"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Pengajar</small>
                                                    <div class="fw-medium">{{ $kelas->teacher->name ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-calendar"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Jadwal</small>
                                                    <div class="fw-medium">
                                                        @if($kelas->jadwal)
                                                            {{ \Carbon\Carbon::parse($kelas->jadwal)->format('H:i') }}
                                                        @else
                                                            -
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-cash"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Biaya</small>
                                                    <div class="fw-bold text-success">
                                                        Rp {{ number_format($kelas->jenisKursus->harga, 0, ',', '.') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-clock"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Durasi</small>
                                                    <div class="fw-medium">{{ $kelas->jenisKursus->durasi_jam }} jam</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 border-start">
                                    <div class="text-center">
                                        <div class="mb-3">
                                            <i class="bi bi-journal-check text-purple" style="font-size: 3rem;"></i>
                                        </div>
                                        <h6 class="fw-bold mb-2">Ringkasan Pendaftaran</h6>
                                        <div class="alert alert-info">
                                            <small>
                                                <i class="bi bi-info-circle me-1"></i>
                                                Pastikan data di bawah sudah benar sebelum melanjutkan
                                            </small>
                                        </div>
                                        
                                        <div class="text-start mb-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <small class="text-muted">Kode Kelas:</small>
                                                <small class="fw-medium">{{ $kelas->kode_kelas }}</small>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <small class="text-muted">Tanggal Mulai:</small>
                                                <small class="fw-medium">{{ date('d/m/Y', strtotime($kelas->tanggal_mulai)) }}</small>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <small class="text-muted">Kapasitas:</small>
                                                <small class="fw-medium">{{ $kelas->terisi }}/{{ $kelas->kapasitas }}</small>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <small class="text-muted">Status:</small>
                                                <span class="badge bg-{{ $kelas->status == 'aktif' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($kelas->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Registration Form -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h6 class="mb-0"><i class="bi bi-clipboard-check me-2"></i> Form Pendaftaran</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('student.proses.pendaftaran', $kelas->id) }}" method="POST">
                                @csrf
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Metode Pembayaran *</label>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <div class="form-check card p-3">
                                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="transfer" value="transfer" checked>
                                                <label class="form-check-label" for="transfer">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-bank text-primary me-2"></i>
                                                        <div>
                                                            <div class="fw-medium">Transfer Bank</div>
                                                            <small class="text-muted">BCA, BRI, Mandiri</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-check card p-3">
                                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="virtual_account" value="virtual_account">
                                                <label class="form-check-label" for="virtual_account">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-credit-card text-success me-2"></i>
                                                        <div>
                                                            <div class="fw-medium">Virtual Account</div>
                                                            <small class="text-muted">VA Bank</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-check card p-3">
                                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="credit_card" value="credit_card">
                                                <label class="form-check-label" for="credit_card">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-credit-card-2-front text-warning me-2"></i>
                                                        <div>
                                                            <div class="fw-medium">Kartu Kredit</div>
                                                            <small class="text-muted">Visa/Mastercard</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-check card p-3">
                                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="cash" value="cash">
                                                <label class="form-check-label" for="cash">
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-cash text-info me-2"></i>
                                                        <div>
                                                            <div class="fw-medium">Tunai</div>
                                                            <small class="text-muted">Di tempat</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="catatan" class="form-label">Catatan (Opsional)</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label" for="terms">
                                            Saya menyetujui <a href="#" class="text-purple">syarat dan ketentuan</a> yang berlaku. Data yang saya berikan adalah benar dan dapat dipertanggungjawabkan.
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="alert alert-warning mb-0">
                                        <small>
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            Setelah mendaftar, Anda akan diarahkan ke halaman pembayaran.
                                        </small>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-purple">
                                            <i class="bi bi-check-circle me-1"></i> Konfirmasi Pendaftaran
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const form = document.querySelector('form');
            const termsCheckbox = document.getElementById('terms');
            const submitButton = form.querySelector('button[type="submit"]');
            
            form.addEventListener('submit', function(e) {
                if (!termsCheckbox.checked) {
                    e.preventDefault();
                    alert('Anda harus menyetujui syarat dan ketentuan terlebih dahulu.');
                    termsCheckbox.focus();
                }
            });
        });
    </script>
</body>
</html>