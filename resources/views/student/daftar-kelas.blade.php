<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

                    <!-- Filter Section -->
                    <div class="card filter-card mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold text-white mb-3"><i class="bi bi-funnel me-2"></i> Filter Kelas</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <select class="form-select" id="filterJenis">
                                        <option value="">Semua Jenis Kursus</option>
                                        @foreach($jenisKursus as $jenis)
                                        <option value="{{ $jenis->id }}">{{ $jenis->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="filterLevel">
                                        <option value="">Semua Level</option>
                                        <option value="Pemula">Pemula</option>
                                        <option value="Menengah">Menengah</option>
                                        <option value="Lanjutan">Lanjutan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="filterStatus">
                                        <option value="">Semua Status</option>
                                        <option value="buka">Buka</option>
                                        <option value="berjalan">Berjalan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Available Classes Grid -->
                    @if($availableClasses->count() > 0)
                    <div class="row" id="classesContainer">
                        @foreach($availableClasses as $class)
                        @php
                            $levelColors = [
                                'Pemula' => 'success',
                                'Menengah' => 'warning',
                                'Lanjutan' => 'danger'
                            ];
                            $levelColor = $levelColors[$class->jenisKursus->level] ?? 'secondary';
                            
                            // Check if class is full
                            $currentStudents = $class->terisi ?? 0;
                            $isFull = $currentStudents >= $class->kapasitas;
                            $availableSeats = $class->kapasitas - $currentStudents;
                            
                            // Check if already registered
                            $alreadyRegistered = false;
                            if(auth()->check() && auth()->user()->role == 'student') {
                                $alreadyRegistered = auth()->user()->pendaftaran()
                                    ->where('kelas_id', $class->id)
                                    ->exists();
                            }
                            
                            // Tentukan harga yang ditampilkan
                            $hargaTampil = $class->harga ?? $class->jenisKursus->harga ?? 0;
                            $hargaAsli = $class->jenisKursus->harga ?? 0;
                            $adaDiskon = $class->harga && $class->harga != $class->jenisKursus->harga;
                        @endphp
                        <div class="col-xl-4 col-lg-6 mb-4 class-item" 
                             data-jenis="{{ $class->jenis_kursus_id }}"
                             data-level="{{ $class->jenisKursus->level ?? '' }}"
                             data-status="{{ $class->status }}">
                            <div class="card available-class-card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title fw-bold mb-1">{{ $class->nama_kelas }}</h5>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-{{ $levelColor }} bg-opacity-10 text-{{ $levelColor }} me-2">
                                                    {{ $class->jenisKursus->level ?? 'N/A' }}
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
                                                Rp {{ number_format($hargaTampil, 0, ',', '.') }}
                                            </h4>
                                            @if($adaDiskon)
                                                <small class="text-muted">
                                                    <s>Rp {{ number_format($hargaAsli, 0, ',', '.') }}</s>
                                                    <span class="badge bg-success ms-1">Diskon!</span>
                                                </small>
                                            @else
                                                <small class="text-muted">per kursus</small>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <p class="card-text text-muted mb-3">
                                        {{ Str::limit($class->deskripsi ?? 'Tidak ada deskripsi', 120) }}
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
                                                    <div class="fw-medium">{{ $class->jenisKursus->durasi_jam ?? 0 }} jam</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Tambahkan informasi pembayaran -->
                                    @if($class->payment_method)
                                    <div class="alert alert-light border mb-3 py-2">
                                        <small>
                                            <i class="bi bi-info-circle text-info me-1"></i>
                                            <strong>Pembayaran:</strong> 
                                            @php
                                                $paymentMethods = [
                                                    'transfer' => 'Transfer Bank',
                                                    'e_wallet' => 'E-Wallet',
                                                    'qris' => 'QRIS',
                                                    'cash' => 'Tunai',
                                                    'lainnya' => 'Lainnya'
                                                ];
                                                $paymentMethod = $paymentMethods[$class->payment_method] ?? $class->payment_method;
                                            @endphp
                                            {{ $paymentMethod }} 
                                            ke {{ Str::limit($class->payment_account ?? 'Rekening Teacher', 30) }}
                                        </small>
                                    </div>
                                    @endif
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">Jenis Kursus</small>
                                            <div class="fw-bold">{{ $class->jenisKursus->nama ?? 'N/A' }}</div>
                                        </div>
                                        
                                        @if($alreadyRegistered)
                                            <button class="btn btn-success" disabled>
                                                <i class="bi bi-check-circle me-1"></i> Sudah Terdaftar
                                            </button>
                                        @elseif($isFull)
                                            <button class="btn btn-outline-secondary" disabled>
                                                <i class="bi bi-x-circle me-1"></i> Kelas Penuh
                                            </button>
                                        @else
                                            <!-- Modal Trigger Button - DIUBAH -->
                                            <button type="button" class="btn btn-purple show-confirm-modal"
                                                    data-kelas-id="{{ $class->id }}"
                                                    data-kelas-nama="{{ $class->nama_kelas }}"
                                                    data-kelas-jenis="{{ $class->jenisKursus->nama ?? '' }}"
                                                    data-kelas-level="{{ $class->jenisKursus->level ?? '' }}"
                                                    data-kelas-harga="{{ $hargaTampil }}">
                                                <i class="bi bi-plus-circle me-1"></i> Daftar Sekarang
                                            </button>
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

    <!-- Single Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalBodyContent">
                    <!-- Content akan diisi via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="daftarForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-purple">
                            <i class="bi bi-check-circle me-1"></i> Ya, Daftar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
            let currentKelasId = null;
            
            // Event handler untuk semua tombol "Daftar Sekarang"
            document.querySelectorAll('.show-confirm-modal').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    currentKelasId = this.getAttribute('data-kelas-id');
                    const kelasNama = this.getAttribute('data-kelas-nama');
                    const kelasJenis = this.getAttribute('data-kelas-jenis');
                    const kelasLevel = this.getAttribute('data-kelas-level');
                    const kelasHarga = this.getAttribute('data-kelas-harga');
                    
                    // Isi konten modal
                    document.getElementById('modalBodyContent').innerHTML = `
                        <div class="alert alert-info">
                            <strong>Detail Kelas:</strong><br>
                            ${kelasNama}<br>
                            <small class="text-muted">${kelasJenis} - ${kelasLevel}</small>
                        </div>
                        
                        <div class="alert alert-warning">
                            <strong>Total Pembayaran:</strong>
                            <div class="h4">Rp ${formatRupiah(kelasHarga)}</div>
                        </div>
                        
                        <p class="mb-0">Yakin ingin mendaftar kelas ini?</p>
                    `;
                    
                    // Set form action
                    document.getElementById('daftarForm').action = `/student/daftar/${currentKelasId}`;
                    
                    // Show modal
                    confirmModal.show();
                });
            });
            
            // Handle form submission
            document.getElementById('daftarForm').addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Memproses...';
                submitBtn.disabled = true;
                
                // Form akan submit secara normal
                // No additional JavaScript needed
            });
            
            // Filter functionality
            const filterJenis = document.getElementById('filterJenis');
            const filterLevel = document.getElementById('filterLevel');
            const filterStatus = document.getElementById('filterStatus');
            const classItems = document.querySelectorAll('.class-item');

            function filterClasses() {
                const jenisValue = filterJenis.value;
                const levelValue = filterLevel.value;
                const statusValue = filterStatus.value;
                let visibleCount = 0;

                classItems.forEach(item => {
                    const jenisMatch = !jenisValue || item.getAttribute('data-jenis') === jenisValue;
                    const levelMatch = !levelValue || item.getAttribute('data-level') === levelValue;
                    const statusMatch = !statusValue || item.getAttribute('data-status') === statusValue;

                    if (jenisMatch && levelMatch && statusMatch) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Update counter
                const counterBadge = document.querySelector('.badge.bg-purple.bg-opacity-10');
                if (counterBadge) {
                    counterBadge.innerHTML = `<i class="bi bi-journals me-1"></i> Total: ${visibleCount} Kelas Tersedia`;
                }
            }

            filterJenis.addEventListener('change', filterClasses);
            filterLevel.addEventListener('change', filterClasses);
            filterStatus.addEventListener('change', filterClasses);
            
            // Alert auto dismiss
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    setTimeout(() => bsAlert.close(), 5000);
                });
            }, 3000);
            
            function formatRupiah(angka) {
                return parseInt(angka).toLocaleString('id-ID');
            }
        });
    </script>
</body>
</html>