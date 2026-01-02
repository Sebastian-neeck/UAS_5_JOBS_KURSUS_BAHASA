@if($data->count() > 0)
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
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama Peserta</th>
                        <th>Kelas</th>
                        <th>Tanggal Daftar</th>
                        <th>Total Bayar</th>
                        <th>Status Pembayaran</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pesertaTable">
                    @foreach($data as $index => $item)
                    @php
                        $statusColors = [
                            'pending' => 'warning',
                            'menunggu_bukti' => 'warning',
                            'menunggu_verifikasi' => 'primary',
                            'lunas' => 'success',
                            'ditolak' => 'danger',
                            'expired' => 'secondary'
                        ];
                        $statusLabels = [
                            'pending' => 'Menunggu Bukti',
                            'menunggu_bukti' => 'Menunggu Bukti',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'lunas' => 'Lunas',
                            'ditolak' => 'Ditolak',
                            'expired' => 'Kadaluarsa'
                        ];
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
                                    <small class="text-muted">{{ $item->student->email ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $item->kelas->nama_kelas ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $item->kelas->kode_kelas ?? '' }}</small>
                        </td>
                        <td>
                            {{ $item->tanggal_daftar ? date('d/m/Y', strtotime($item->tanggal_daftar)) : '-' }}
                        </td>
                        <td class="fw-bold">
                            Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="status-badge bg-{{ $statusColors[$item->status_pembayaran] ?? 'secondary' }}">
                                {{ $statusLabels[$item->status_pembayaran] ?? ucfirst($item->status_pembayaran) }}
                            </span>
                            @if($item->metode_pembayaran)
                            <br>
                            <small class="text-muted">{{ $item->metode_pembayaran }}</small>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group" role="group">
                                @if($item->bukti_transfer)
                                <button type="button" class="btn btn-sm btn-outline-info" onclick="viewBuktiTransfer({{ $item->id }})" title="Lihat Bukti Transfer">
                                    <i class="bi bi-receipt"></i>
                                </button>
                                @endif
                                
                                @if($item->status_pembayaran === 'menunggu_verifikasi')
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="showVerifikasiModal({{ $item->id }})" title="Verifikasi">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                                @endif
                                
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#updateNilaiModal{{ $item->id }}" title="Update Nilai">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Update Nilai -->
                    <div class="modal fade" id="updateNilaiModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Nilai Peserta</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('teacher.pendaftaran.update-nilai', $item->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Peserta</label>
                                            <input type="text" class="form-control" value="{{ $item->student->name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Nilai Akhir (0-100)</label>
                                                <input type="number" name="nilai_akhir" class="form-control" 
                                                       value="{{ $item->nilai_akhir ?? 0 }}" min="0" max="100" step="0.1" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Kehadiran (%)</label>
                                                <input type="number" name="persentase_kehadiran" class="form-control" 
                                                       value="{{ $item->persentase_kehadiran ?? 0 }}" min="0" max="100" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Status Kelulusan</label>
                                            <select name="status_kelulusan" class="form-select" required>
                                                <option value="proses" {{ $item->status_kelulusan == 'proses' ? 'selected' : '' }}>Proses</option>
                                                <option value="lulus" {{ $item->status_kelulusan == 'lulus' ? 'selected' : '' }}>Lulus</option>
                                                <option value="tidak lulus" {{ $item->status_kelulusan == 'tidak lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                            </select>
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
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Menampilkan {{ $data->count() }} peserta
            </small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@else
<div class="card">
    <div class="card-body text-center py-5">
        <div class="mb-3">
            <i class="bi bi-people text-muted" style="font-size: 3.5rem;"></i>
        </div>
        <h5 class="text-muted mb-2">Tidak ada peserta</h5>
        <p class="text-muted">Tidak ada peserta dengan status ini.</p>
    </div>
</div>
@endif