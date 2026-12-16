<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ระบบเบิก-รับหมึกพิมพ์') - บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

    <!-- Google Fonts: Prompt -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bs-font-sans-serif: 'Prompt', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --app-bg: #f8fafc;
            --surface-bg: #ffffff;
            --border-subtle: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --brand-dark: #0f172a;
            --brand-accent: #f59e0b;
        }

        body {
            font-family: var(--bs-font-sans-serif);
            background-color: var(--app-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .app-container {
            max-width: 1320px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(15, 23, 42, 0.97);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.78) !important;
            padding: 0.45rem 0.85rem !important;
            border-radius: 0.55rem;
            transition: background-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff !important;
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff !important;
            font-weight: 600;
        }

        /* Cards & Surfaces */
        .card {
            border: 1px solid var(--border-subtle);
            border-radius: 0.9rem;
            background-color: var(--surface-bg);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .card-interactive:hover {
            box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }

        .stat-card .icon-box {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        .badge-color-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            display: inline-block;
            vertical-align: middle;
            border: 1px solid rgba(15, 23, 42, 0.18);
            flex-shrink: 0;
        }

        /* Controls & Buttons */
        .btn {
            border-radius: 0.55rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        .btn-amber {
            background-color: #fbbf24;
            border-color: #f59e0b;
            color: #0f172a;
            font-weight: 600;
        }

        .btn-amber:hover, .btn-amber:focus {
            background-color: #f59e0b;
            border-color: #d97706;
            color: #0f172a;
        }

        .form-control, .form-select {
            border-color: #cbd5e1;
            border-radius: 0.55rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .input-group-text {
            border-color: #cbd5e1;
        }

        /* Tables */
        .table-responsive {
            border-radius: 0.75rem;
        }

        .table > :not(caption) > * > * {
            padding: 0.8rem 0.9rem;
        }

        .table th {
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            color: #475569;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            border-bottom-color: #f1f5f9;
        }

        .table-hover > tbody > tr:hover > * {
            background-color: #f8fafc;
        }

        .pagination {
            margin-bottom: 0;
        }

        /* Mobile Bottom Quick Bar */
        .mobile-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-top: 1px solid #e2e8f0;
            padding: 0.5rem 0.75rem;
            box-shadow: 0 -4px 12px rgba(15, 23, 42, 0.06);
        }

        @media (max-width: 767.98px) {
            body {
                padding-bottom: 70px;
            }
        }

        @media print {
            .mobile-bottom-bar {
                display: none !important;
            }
            body {
                padding-bottom: 0 !important;
            }
        }

        footer {
            margin-top: auto;
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container-fluid app-container px-3 px-lg-4">
            <a class="navbar-brand d-flex align-items-center gap-2 me-lg-4" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="โลโก้ บิ๊กล็อต โฮมโปรดักส์" class="rounded-2 shadow-sm" style="height: 38px; width: auto; object-fit: cover;">
                <div class="lh-sm">
                    <div class="fw-bold text-white" style="font-size: 0.98rem;">บิ๊กล็อต โฮมโปรดักส์</div>
                    <small class="text-white-50 d-block" style="font-size: 0.7rem;">ระบบจัดการสต็อกและเบิก-รับหมึก</small>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-grid-1x2 me-1"></i> แดชบอร์ด
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('inks.*') ? 'active' : '' }}" href="{{ route('inks.index') }}">
                            <i class="bi bi-box-seam me-1"></i> คลังหมึกพิมพ์
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.show') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                            <i class="bi bi-clock-history me-1"></i> ประวัติเบิก-รับ
                        </a>
                    </li>

                    {{-- Admin Shortcuts (kept concise in a dropdown so navbar stays clean) --}}
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transactions.stock_in*') ? 'active' : '' }}" href="{{ route('transactions.stock_in') }}">
                                <i class="bi bi-box-arrow-in-down text-success me-1"></i> รับเข้าสต็อก
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('departments.*', 'users.*', 'backup.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-sliders me-1"></i> จัดการระบบ
                            </a>
                            <ul class="dropdown-menu shadow border-0 mt-2 p-2" style="border-radius: 0.75rem; min-width: 210px;">
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small {{ request()->routeIs('departments.*') ? 'active' : '' }}" href="{{ route('departments.index') }}">
                                        <i class="bi bi-building me-2 text-primary"></i> แผนก / ฝ่าย
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                        <i class="bi bi-people me-2 text-primary"></i> จัดการผู้ใช้งาน
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small {{ request()->routeIs('backup.*') ? 'active' : '' }}" href="{{ route('backup.index') }}">
                                        <i class="bi bi-cloud-arrow-down me-2 text-warning"></i> สำรอง & กู้คืนข้อมูล
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                </ul>

                <!-- Fast Actions & Auth Status -->
                <div class="d-flex flex-wrap align-items-center gap-2 pt-2 pt-lg-0">
                    <a href="{{ route('transactions.stock_out') }}" class="btn btn-amber btn-sm px-3 d-inline-flex align-items-center gap-1 shadow-sm">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>เบิกหมึก</span>
                    </a>

                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('transactions.stock_in') }}" class="btn btn-success btn-sm px-3 d-inline-flex align-items-center gap-1 shadow-sm">
                            <i class="bi bi-plus-lg"></i>
                            <span>รับเข้า</span>
                        </a>

                        <!-- Admin Profile Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle d-inline-flex align-items-center gap-2 border-secondary" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="badge bg-danger rounded-pill" style="font-size: 0.65rem;">Admin</span>
                                <span class="small fw-medium text-truncate" style="max-width: 120px;">
                                    {{ auth()->user()->name }}
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" style="border-radius: 0.75rem; min-width: 230px;">
                                <li class="px-3 py-2 border-bottom mb-1">
                                    <div class="fw-bold text-dark small">{{ auth()->user()->name }}</div>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">{{ auth()->user()->email }}</small>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small" href="{{ route('inks.create') }}">
                                        <i class="bi bi-plus-circle me-2 text-primary"></i> เพิ่มรุ่นหมึกใหม่
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small" href="{{ route('transactions.stock_in') }}">
                                        <i class="bi bi-box-arrow-in-down me-2 text-success"></i> รับหมึกเข้าสต็อก
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small" href="{{ route('departments.index') }}">
                                        <i class="bi bi-building me-2 text-secondary"></i> จัดการแผนก
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small" href="{{ route('users.index') }}">
                                        <i class="bi bi-people me-2 text-secondary"></i> จัดการผู้ใช้งาน
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 small" href="{{ route('backup.index') }}">
                                        <i class="bi bi-cloud-arrow-down me-2 text-warning"></i> สำรอง & กู้คืนข้อมูล
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-2 py-2 small text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm border-secondary d-inline-flex align-items-center gap-1">
                            <i class="bi bi-shield-lock"></i>
                            <span>ผู้ดูแลระบบ</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content Container -->
    <main class="container-fluid app-container px-3 px-lg-4 py-4 flex-grow-1">

        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 border-start border-4 border-success shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div class="flex-grow-1 small fw-medium">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 border-0 border-start border-4 border-danger shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div class="flex-grow-1 small fw-medium">
                    {{ session('error') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 border-start border-4 border-danger shadow-sm rounded-3 mb-4" role="alert">
                <div class="d-flex align-items-center gap-2 mb-1 small fw-bold">
                    <i class="bi bi-x-circle-fill fs-5"></i>
                    <span>เกิดข้อผิดพลาดในการบันทึกข้อมูล:</span>
                </div>
                <ul class="mb-0 ps-4 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Yield View Content -->
        @yield('content')
    </main>

    <!-- Mobile Sticky Bottom Quick Bar -->
    <div class="mobile-bottom-bar d-md-none">
        <div class="d-flex justify-content-around align-items-center gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-sm flex-fill {{ request()->routeIs('dashboard') ? 'btn-dark' : 'btn-light text-secondary' }} py-2">
                <i class="bi bi-grid-1x2 d-block fs-6"></i>
                <span style="font-size: 0.72rem;">หน้าหลัก</span>
            </a>
            <a href="{{ route('inks.index') }}" class="btn btn-sm flex-fill {{ request()->routeIs('inks.*') ? 'btn-dark' : 'btn-light text-secondary' }} py-2">
                <i class="bi bi-box-seam d-block fs-6"></i>
                <span style="font-size: 0.72rem;">คลังหมึก</span>
            </a>
            <a href="{{ route('transactions.stock_out') }}" class="btn btn-sm btn-amber flex-fill py-2 shadow-sm">
                <i class="bi bi-box-arrow-up-right d-block fs-6"></i>
                <span style="font-size: 0.72rem;">เบิกหมึก</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="btn btn-sm flex-fill {{ request()->routeIs('transactions.index', 'transactions.show') ? 'btn-dark' : 'btn-light text-secondary' }} py-2">
                <i class="bi bi-clock-history d-block fs-6"></i>
                <span style="font-size: 0.72rem;">ประวัติ</span>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-3 text-center text-muted small bg-white border-top mt-auto">
        <div class="container-fluid app-container px-3 px-lg-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div>
                <strong>บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด</strong> &copy; {{ date('Y') }} &bull; ระบบจัดการสต็อกและเบิก-รับหมึกพิมพ์
            </div>
            <div class="text-secondary">
                Big Lot Home Products Co., Ltd. &bull; All Rights Reserved
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
