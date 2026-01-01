<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="container-fluid p-4">
        <!-- Welcome Alert -->
        <div class="alert alert-primary alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-info-circle-fill me-3" style="font-size: 1.5rem;"></i>
            <div class="flex-grow-1">
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Anda login sebagai Administrator.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-lg-6">
                <div class="card stat-card border-start border-primary border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Teachers</h6>
                                <h3 class="mb-0">{{ $totalTeachers ?? 0 }}</h3>
                                <small class="text-muted">Pengajar Aktif</small>
                            </div>
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6">
                <div class="card stat-card border-start border-success border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Students</h6>
                                <h3 class="mb-0">{{ $totalStudents ?? 0 }}</h3>
                                <small class="text-muted">Siswa Terdaftar</small>
                            </div>
                            <div class="stat-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6">
                <div class="card stat-card border-start border-warning border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Kelas</h6>
                                <h3 class="mb-0">{{ $totalKelas ?? 0 }}</h3>
                                <small class="text-muted">Kelas Aktif</small>
                            </div>
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-journal-text"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6">
                <div class="card stat-card border-start border-info border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Pendaftaran</h6>
                                <h3 class="mb-0">{{ $totalPendaftaran ?? 0 }}</h3>
                                <small class="text-muted">Registrasi</small>
                            </div>
                            <div class="stat-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Pendaftaran -->
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i> Pendaftaran Terbaru</h5>
                <a href="{{ route('admin.pendaftaran') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if(isset($recentPendaftaran) && $recentPendaftaran->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Student</th>
                                <th>Kelas</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPendaftaran as $pendaftaran)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $pendaftaran->kode_pendaftaran }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                            <i class="bi bi-person text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium">{{ $pendaftaran->student->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $pendaftaran->student->email ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $pendaftaran->kelas->nama_kelas ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $pendaftaran->kelas->kode_kelas ?? '' }}</small>
                                </td>
                                <td>
                                    @if($pendaftaran->tanggal_daftar)
                                        <div class="fw-medium">{{ date('d/m/Y', strtotime($pendaftaran->tanggal_daftar)) }}</div>
                                        <small class="text-muted">{{ date('H:i', strtotime($pendaftaran->created_at)) }}</small>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $pendaftaran->status_pembayaran == 'lunas' ? 'success' : ($pendaftaran->status_pembayaran == 'pending' ? 'warning' : 'danger') }} d-flex align-items-center" style="width: fit-content;">
                                        <i class="bi bi-{{ $pendaftaran->status_pembayaran == 'lunas' ? 'check-circle' : ($pendaftaran->status_pembayaran == 'pending' ? 'clock' : 'x-circle') }} me-1"></i>
                                        {{ ucfirst($pendaftaran->status_pembayaran) }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold">
                                    Rp {{ number_format($pendaftaran->total_bayar, 0, ',', '.') }}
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
                    <h5 class="text-muted mb-2">Belum ada data pendaftaran</h5>
                    <p class="text-muted">Tidak ada pendaftaran baru saat ini.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>