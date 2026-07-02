<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Sistem Pengajuan Voucher')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

  <style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc !important; /* light gray/blueish */
    }
    
    /* Sidebar Styling */
    .app-sidebar {
        background-color: #1E3A8A !important; /* Dark Blue */
    }
    .sidebar-brand {
        background-color: #172554 !important;
        border-bottom: 1px solid rgba(255,255,255,0.1) !important;
    }
    .brand-text {
        color: #ffffff !important;
        font-weight: 600 !important;
    }
    .nav-sidebar .nav-link {
        color: rgba(255,255,255,0.8) !important;
        border-radius: 8px !important;
        margin: 0 8px 4px 8px !important;
    }
    .nav-sidebar .nav-link:hover {
        background-color: rgba(255,255,255,0.1) !important;
        color: #ffffff !important;
    }
    .nav-sidebar .nav-link.active {
        background-color: rgba(255,255,255,0.2) !important;
        color: #ffffff !important;
        font-weight: 600;
    }
    .nav-header {
        color: rgba(255,255,255,0.5) !important;
        font-size: 0.75rem !important;
        letter-spacing: 0.5px;
    }

    /* Top Navbar */
    .app-header {
        background-color: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 0.5rem 1rem !important;
    }
    .navbar-light .navbar-nav .nav-link {
        color: #475569 !important;
    }

    /* Cards */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .card-header {
        background-color: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        border-radius: 12px 12px 0 0 !important;
        padding: 1rem 1.25rem;
    }
    .card-title {
        font-weight: 600;
        color: #1e293b;
    }
    
    /* Custom Stats Widget (Like the reference image) */
    .stat-widget {
        background: #ffffff;
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 1rem;
    }
    .stat-info h5 {
        margin: 0;
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 500;
    }
    .stat-info h2 {
        margin: 0;
        font-size: 1.5rem;
        color: #0f172a;
        font-weight: 700;
    }
    /* Tables */
    .table {
        margin-bottom: 0;
        color: #334155;
    }
    .table th, .table td {
        vertical-align: middle;
        padding: 1rem 1.25rem;
        border-top: none;
        border-bottom: 1px solid #f1f5f9;
        border-left: none !important;
        border-right: none !important;
    }
    .table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #94a3b8;
        font-weight: 600;
        letter-spacing: 0.05em;
        border-bottom-width: 1px;
        background-color: transparent !important;
    }
    .table-bordered {
        border: none !important;
    }
    .table-bordered th, .table-bordered td {
        border: none !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .table-hover tbody tr:hover {
        background-color: #f8fafc;
    }
    .table tbody tr:last-child td {
        border-bottom: none !important;
    }
  </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <!-- Navbar -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid align-items-center">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"> 
            <a class="nav-link text-secondary" data-lte-toggle="sidebar" href="#" role="button" style="padding-left: 0;">
                <i class="bi bi-list fs-4"></i>
            </a> 
        </li>
        <li class="nav-item d-none d-md-block ms-3 border-start border-3 border-primary ps-3">
            <h4 class="mb-0 fw-bold text-dark" style="font-size: 1.2rem;">@yield('page-title')</h4>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item me-3">
            <div class="d-flex align-items-center rounded-pill px-3 py-1" style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
                <i class="bi bi-person-circle me-2 fs-5" style="color: #047857;"></i>
                <span class="fw-medium" style="font-size: 0.9rem;">
                    {{ auth()->user()->name }} <span class="mx-1" style="color: #10b981;">&bull;</span> {{ auth()->user()->roles->pluck('name')->first() ?? 'User' }}
                </span>
            </div>
        </li>
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}" class="mb-0" id="logout-form">
            @csrf
            <button type="submit" class="btn btn-sm rounded-pill px-3 fw-medium d-flex align-items-center" style="color: #dc3545; border: 1px solid #dc3545; background-color: transparent;">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand"> 
        <a href="{{ route('dashboard') }}" class="brand-link text-decoration-none d-flex align-items-center justify-content-center"> 
            <i class="bi bi-building fs-5 me-2" style="color: #60a5fa;"></i>
            <span class="brand-text fw-bold" style="letter-spacing: 0.5px;">IBP Voucher</span> 
        </a> 
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
          <li class="nav-item"> 
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"> 
              <i class="nav-icon bi bi-speedometer"></i> <p>Dashboard</p> 
            </a> 
          </li>
          
          {{-- MENU UNTUK USER: Pengajuan Voucher --}}
          @role('User')
          <li class="nav-header">VOUCHER</li>
          <li class="nav-item"> 
            <a href="{{ route('vouchers.index') }}" class="nav-link {{ request()->routeIs('vouchers.*') ? 'active' : '' }}"> 
              <i class="nav-icon bi bi-file-earmark-text"></i> <p>Pengajuan Voucher</p> 
            </a> 
          </li>
          @endrole

          {{-- MENU UNTUK ADMIN --}}
          @role('Admin')
          <li class="nav-header">VOUCHER</li>
          <li class="nav-item"> 
            <a href="{{ route('vouchers.riwayat') }}" class="nav-link {{ request()->routeIs('vouchers.riwayat') ? 'active' : '' }}"> 
              <i class="nav-icon bi bi-clock-history"></i> <p>Riwayat Pengajuan</p> 
            </a> 
          </li>
          @endrole

          {{-- MENU UNTUK ADMIN: Master Data Keuangan --}}
          @role('Admin')
          <li class="nav-header">MASTER DATA</li>
          <li class="nav-item"> 
            <a href="{{ route('pos_biayas.index') }}" class="nav-link {{ request()->routeIs('pos_biayas.*') ? 'active' : '' }}"> 
              <i class="nav-icon bi bi-tags"></i> <p>Pos Biaya</p> 
            </a> 
          </li>
          @endrole

          {{-- MENU UNTUK SUPER ADMIN: Administrator --}}
          @role('Super Admin')
          <li class="nav-header">ADMINISTRATOR</li>
          <li class="nav-item"> 
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"> 
              <i class="nav-icon bi bi-people"></i> <p>Data User</p> 
            </a> 
          </li>
          <li class="nav-item"> 
            <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"> 
              <i class="nav-icon bi bi-shield-lock"></i> <p>Data Role</p> 
            </a> 
          </li>
          <li class="nav-item"> 
            <a href="{{ route('bagians.index') }}" class="nav-link {{ request()->routeIs('bagians.*') ? 'active' : '' }}"> 
              <i class="nav-icon bi bi-building"></i> <p>Data Bagian</p> 
            </a> 
          </li>
          @endrole
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content -->
  <main class="app-main">
    <!-- <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6">
            <h3 class="mb-0">@yield('page-title')</h3>
          </div>
        </div>
      </div>
    </div> -->
    <div class="app-content">
      <div class="container-fluid">
        {{-- Flash messages removed from here since they are handled by SweetAlert2 --}}
        
        @yield('content')
      </div>
    </div>
  </main>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Intercept form submissions
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                // Ignore logout form or GET forms
                if (this.id === 'logout-form' || this.method.toUpperCase() === 'GET') {
                    return;
                }

                e.preventDefault(); // Stop form submission
                
                // Cek apakah ini form delete (mencari input name="_method" value="DELETE")
                const isDeleteForm = Array.from(this.elements).some(el => el.name === '_method' && el.value.toUpperCase() === 'DELETE');
                
                let swalConfig = {};
                
                if (isDeleteForm) {
                    swalConfig = {
                        title: 'Konfirmasi Hapus',
                        text: 'Apakah Anda yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545', // Danger Red
                        cancelButtonColor: '#6c757d', // Secondary Gray
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0'
                        }
                    };
                } else {
                    swalConfig = {
                        title: 'Konfirmasi Simpan',
                        text: 'Apakah Anda yakin ingin menyimpan data ini?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#1E3A8A', // Dark Blue
                        cancelButtonColor: '#dc3545', // Danger Red
                        confirmButtonText: 'Ya, Simpan!',
                        cancelButtonText: 'Batal',
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0'
                        }
                    };
                }

                Swal.fire(swalConfig).then((result) => {
                    if (result.isConfirmed) {
                        // Create a loading state
                        Swal.fire({
                            title: isDeleteForm ? 'Menghapus...' : 'Menyimpan...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        this.submit(); // Submit the form
                    }
                });
            });
        });
        
        // Show success alert using SweetAlert if there's a session success message
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#10b981',
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0'
                }
            });
        @endif
        
        // Error alerts
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Ada kesalahan dalam pengisian form. Silakan periksa kembali.',
                confirmButtonColor: '#dc3545',
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0'
                }
            });
        @endif
    });
</script>
@yield('scripts')
</body>
</html>
