<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Peserta') }}
        </h2>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><i class="bi bi-people me-2"></i> Daftar Peserta Semua Kelas</h5>
                    <p class="text-muted mb-0">Total peserta di semua kelas Anda: {{ $peserta->count() }}</p>
                </div>
                <a href="{{ route('teacher.kelas') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas
                </a>
            </div>
            <div class="card-body">
                @if($peserta->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Tanggal Daftar</th>
                                <th>Status Pembayaran</th>
                                <th>Status Kelulusan</th>
                                <th>Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peserta as $item)
                            <tr>
                                <td>{{ $item->student->name ?? 'N/A' }}</td>
                                <td>{{ $item->kelas->nama_kelas ?? 'N/A' }}</td>
                                <td>{{ $item->tanggal_daftar ? date('d/m/Y', strtotime($item->tanggal_daftar)) : 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->status_pembayaran == 'lunas' ? 'success' : ($item->status_pembayaran == 'pending' ? 'warning' : 'danger') }}">
                                        {{ $item->status_pembayaran }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->status_kelulusan == 'lulus' ? 'success' : ($item->status_kelulusan == 'tidak lulus' ? 'danger' : 'info') }}">
                                        {{ $item->status_kelulusan }}
                                    </span>
                                </td>
                                <td>{{ $item->nilai_akhir ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-people display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada peserta</h5>
                    <p class="text-muted">Belum ada siswa yang mendaftar ke kelas Anda.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>