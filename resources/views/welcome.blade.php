<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kursus Bahasa - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .nav-link {
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                <i class="bi bi-translate me-2"></i>Sistem Kursus Bahasa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link" style="border: none; background: none;">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Belajar Bahasa dengan Sistem Terbaik</h1>
                    <p class="lead mb-4">Platform kursus bahasa online dengan pengajar profesional dan materi berkualitas untuk semua level.</p>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-4">Go to Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 me-2">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Login</a>
                    @endauth
                </div>
                <div class="col-lg-6">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Language Learning" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="fw-bold">Fitur Utama</h2>
                    <p class="text-muted">Platform kami menyediakan semua yang Anda butuhkan</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon bg-primary text-white mx-auto">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4>Pengajar Profesional</h4>
                        <p class="text-muted">Diajar oleh pengajar berpengalaman dengan metode pembelajaran terbaik</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon bg-success text-white mx-auto">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h4>Kelas Online</h4>
                        <p class="text-muted">Akses kelas dari mana saja dengan platform pembelajaran interaktif</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon bg-warning text-white mx-auto">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <h4>Materi Lengkap</h4>
                        <p class="text-muted">Materi pembelajaran yang terstruktur untuk semua level kemampuan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Info Section -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card border-0 shadow">
                        <div class="card-body p-4">
                            <h4 class="text-center mb-4">Demo Accounts</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center p-3">
                                        <div class="feature-icon bg-danger text-white mx-auto mb-3">
                                            <i class="bi bi-person-check"></i>
                                        </div>
                                        <h6>Admin</h6>
                                        <p class="small mb-1">admin@kursus.com</p>
                                        <p class="small text-muted">password123</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3">
                                        <div class="feature-icon bg-info text-white mx-auto mb-3">
                                            <i class="bi bi-person-badge"></i>
                                        </div>
                                        <h6>Teacher</h6>
                                        <p class="small mb-1">sarah@teacher.com</p>
                                        <p class="small text-muted">password123</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3">
                                        <div class="feature-icon bg-success text-white mx-auto mb-3">
                                            <i class="bi bi-mortarboard"></i>
                                        </div>
                                        <h6>Student</h6>
                                        <p class="small mb-1">budi@student.com</p>
                                        <p class="small text-muted">password123</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Sistem Kursus Bahasa</h5>
                    <p class="mb-0">Platform pembelajaran bahasa terbaik dengan teknologi terkini.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">&copy; {{ date('Y') }} Sistem Kursus Bahasa. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>