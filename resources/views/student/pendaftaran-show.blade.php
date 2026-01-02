<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container py-4">
        <h2>Detail Pendaftaran</h2>
        <div class="card">
            <div class="card-body">
                <h5>Kelas: {{ $pendaftaran->kelas->nama_kelas }}</h5>
                <p>Kode: {{ $pendaftaran->kode_pendaftaran }}</p>
                <p>Total Bayar: Rp {{ number_format($pendaftaran->total_bayar, 0, ',', '.') }}</p>
                <p>Status: {{ $pendaftaran->status_pembayaran }}</p>
                <a href="{{ route('student.pendaftaran') }}" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>