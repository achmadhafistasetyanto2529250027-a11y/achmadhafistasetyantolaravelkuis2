{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduKurso - Platform Kursus Online')</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    {{-- SweetAlert2 --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f4f8; }

        /* Navbar */
        .navbar-brand { font-weight: 700; font-size: 1.4rem; color: #fff !important; }
        .navbar-custom { background: linear-gradient(135deg, #1e3a5f, #2d6a4f); }

        /* Sidebar */
        .sidebar { min-height: calc(100vh - 56px); background: #fff;
                   border-right: 1px solid #e2e8f0; padding-top: 1rem; }
        .sidebar .nav-link { color: #4a5568; border-radius: 8px; margin: 2px 8px;
                             padding: 10px 16px; font-size: 0.9rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: linear-gradient(135deg, #1e3a5f20, #2d6a4f20);
            color: #1e3a5f; font-weight: 600; }
        .sidebar .nav-link i { margin-right: 8px; }

        /* Card */
        .card { border: none; border-radius: 12px;
                box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .card-header { background: linear-gradient(135deg, #1e3a5f, #2d6a4f);
                       color: white; border-radius: 12px 12px 0 0 !important; }

        /* Buttons */
        .btn-primary { background: linear-gradient(135deg, #1e3a5f, #2d6a4f);
                       border: none; }
        .btn-primary:hover { background: linear-gradient(135deg, #163050, #245c44);
                             border: none; }

        /* Badges */
        .badge-level-Pemula   { background-color: #28a745; }
        .badge-level-Menengah { background-color: #fd7e14; }
        .badge-level-Lanjutan { background-color: #dc3545; }

        /* Page header */
        .page-header { background: #fff; border-radius: 12px;
                       padding: 20px 24px; margin-bottom: 20px;
                       box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .page-header h4 { margin: 0; font-weight: 700; color: #1e3a5f; }

        /* Table */
        .table thead th { background: #f8fafc; color: #4a5568;
                          font-weight: 600; font-size: 0.85rem;
                          text-transform: uppercase; letter-spacing: 0.5px; }
        .table-hover tbody tr:hover { background: #f0f7ff; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="{{ route('courses.index') }}">
            <i class="bi bi-mortarboard-fill me-2"></i>EduKurso
        </a>
        <span class="navbar-text text-white-50 small">
            Platform Kursus Online
        </span>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        {{-- SIDEBAR --}}
        <div class="col-md-2 sidebar d-none d-md-block">
            <ul class="nav flex-column mt-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                       href="{{ route('courses.index') }}">
                        <i class="bi bi-play-circle"></i> Kursus
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                       href="{{ route('categories.index') }}">
                        <i class="bi bi-tags"></i> Kategori
                    </a>
                </li>
            </ul>
        </div>

        {{-- MAIN CONTENT --}}
        <main class="col-md-10 ms-sm-auto px-4 py-4">
            @yield('content')
        </main>

    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Tampilkan flash message dengan SweetAlert
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
        });
    @endif

    // Konfirmasi hapus dengan SweetAlert
    function confirmDelete(formId, itemName) {
        Swal.fire({
            title: 'Hapus Data?',
            text: itemName + ' akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }
</script>

@yield('scripts')
</body>
</html>
