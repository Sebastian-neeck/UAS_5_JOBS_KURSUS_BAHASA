<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ route('dashboard') }}">
            <i class="bi bi-translate me-2"></i>Sistem Kursus Bahasa
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                    @elseif(auth()->user()->isTeacher())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('teacher.*') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                    @elseif(auth()->user()->isStudent())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('student.*') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i> Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i> Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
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

<div class="container-fluid">
    <div class="row">
        @auth
            @if(auth()->user()->isAdmin())
                <!-- Admin Sidebar -->
                <div class="col-lg-2 d-none d-lg-block sidebar">
                    <div class="p-3">
                        <div class="text-center mb-4">
                            <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-person-check-fill text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <h6 class="mt-3 mb-0">{{ Auth::user()->name }}</h6>
                            <small class="text-white-50">Administrator</small>
                        </div>
                        
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.teachers') ? 'active' : '' }}" href="{{ route('admin.teachers') }}">
                                    <i class="bi bi-people me-2"></i> Teachers
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.students') ? 'active' : '' }}" href="{{ route('admin.students') }}">
                                    <i class="bi bi-mortarboard me-2"></i> Students
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.kelas') ? 'active' : '' }}" href="{{ route('admin.kelas') }}">
                                    <i class="bi bi-journal-text me-2"></i> Kelas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.pendaftaran') ? 'active' : '' }}" href="{{ route('admin.pendaftaran') }}">
                                    <i class="bi bi-clipboard-check me-2"></i> Pendaftaran
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.jenis-kursus') ? 'active' : '' }}" href="{{ route('admin.jenis-kursus') }}">
                                    <i class="bi bi-list-task me-2"></i> Jenis Kursus
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-10">
            @elseif(auth()->user()->isTeacher())
                <!-- Teacher Sidebar -->
                <div class="col-lg-2 d-none d-lg-block sidebar">
                    <div class="p-3">
                        <div class="text-center mb-4">
                            <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-person-badge text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <h6 class="mt-3 mb-0">{{ Auth::user()->name }}</h6>
                            <small class="text-white-50">Teacher</small>
                        </div>
                        
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('teacher.kelas') ? 'active' : '' }}" href="{{ route('teacher.kelas') }}">
                                    <i class="bi bi-journal-text me-2"></i> Kelas Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('teacher.peserta.*') ? 'active' : '' }}" href="{{ route('teacher.peserta.daftar') }}">
                                    <i class="bi bi-people me-2"></i> Daftar Peserta
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i> Profile
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-10">
            @elseif(auth()->user()->isStudent())
                <!-- Student Sidebar -->
                <div class="col-lg-2 d-none d-lg-block sidebar">
                    <div class="p-3">
                        <div class="text-center mb-4">
                            <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-person-circle text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <h6 class="mt-3 mb-0">{{ Auth::user()->name }}</h6>
                            <small class="text-white-50">Student</small>
                        </div>
                        
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.kelas') ? 'active' : '' }}" href="{{ route('student.kelas') }}">
                                    <i class="bi bi-book me-2"></i> Kelas Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.daftar-kelas') ? 'active' : '' }}" href="{{ route('student.daftar-kelas') }}">
                                    <i class="bi bi-plus-circle me-2"></i> Daftar Kelas Baru
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.pendaftaran') ? 'active' : '' }}" href="{{ route('student.pendaftaran') }}">
                                    <i class="bi bi-clipboard-check me-2"></i> Pendaftaran
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.riwayat-kelas') ? 'active' : '' }}" href="{{ route('student.riwayat-kelas') }}">
                                    <i class="bi bi-journal-text me-2"></i> Riwayat Kelas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i> Profile
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-10">
            @endif
        @endauth