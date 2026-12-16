<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบผู้ดูแล - บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

    <!-- Google Fonts: Prompt -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 70%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .auth-card {
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.25rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            overflow: hidden;
            width: 100%;
            max-width: 430px;
        }

        .form-control {
            border-radius: 0.6rem;
            padding: 0.65rem 0.9rem;
            border-color: #cbd5e1;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .btn {
            border-radius: 0.6rem;
            padding: 0.65rem 1rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="auth-card card bg-white">
    <div class="card-body p-4 p-sm-5">
        <!-- Logo & Header -->
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.jpg') }}" alt="โลโก้ บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด" class="rounded-4 shadow-sm border mb-3" style="height: 72px; width: auto; object-fit: cover;">
            <h5 class="fw-bold mb-1 text-dark">บริษัท บิ๊กล็อต โฮมโปรดักส์ จำกัด</h5>
            <p class="text-muted small mb-0">เข้าสู่ระบบสำหรับผู้ดูแลคลัง (Admin)</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show small rounded-3" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show small rounded-3" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show small rounded-3" role="alert">
                <i class="bi bi-x-circle me-1"></i> {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="emailInput" class="form-label fw-semibold small text-muted">อีเมล (Email)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="emailInput" value="{{ old('email') }}" class="form-control border-start-0" placeholder="admin@stock.com" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="passwordInput" class="form-label fw-semibold small text-muted">รหัสผ่าน (Password)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control border-start-0 border-end-0" placeholder="••••••••" required>
                    <button type="button" class="btn btn-outline-secondary border-start-0 bg-light text-muted" id="togglePasswordBtn" title="แสดง/ซ่อนรหัสผ่าน">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                    <label class="form-check-label small text-muted" for="remember">
                        จดจำการเข้าสู่ระบบ
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> เข้าสู่ระบบ
            </button>
        </form>

        <div class="text-center mt-3 pt-3 border-top">
            <a href="{{ route('dashboard') }}" class="small text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> กลับสู่หน้าหลัก (พนักงานเบิกหมึกไม่ต้องล็อกอิน)
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePasswordBtn').addEventListener('click', function () {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('togglePasswordIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
</script>
</body>
</html>
