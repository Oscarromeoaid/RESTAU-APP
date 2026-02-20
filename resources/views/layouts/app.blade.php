<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Restaurant Management')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; background: #f8f9fa; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            display: flex;
            flex-direction: column;  /* clé : flexbox vertical */
            transition: all 0.3s;
        }

        .sidebar .brand {
            padding: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            flex-shrink: 0;  /* ne rétrécit pas */
        }

        .sidebar .nav-scroll {
            flex: 1;             /* prend tout l'espace disponible */
            overflow-y: auto;    /* scroll si trop de liens */
            padding-bottom: 8px;
        }

        /* scrollbar discrète */
        .sidebar .nav-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar .nav-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar .nav-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.75);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.15);
        }
        .sidebar .nav-section {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
            padding: 15px 20px 5px;
        }

        /* ── PROFIL BAS ── */
        .sidebar .sidebar-footer {
            flex-shrink: 0;   /* ne rétrécit pas */
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.15);
        }
        .sidebar-footer .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .sidebar-footer .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-footer .user-email {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.45);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-footer .btn-logout {
            margin-top: 10px;
            width: 100%;
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.8);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px;
            font-size: 0.8rem;
            padding: 7px;
            transition: all 0.2s;
        }
        .sidebar-footer .btn-logout:hover {
            background: rgba(255,255,255,0.16);
            color: #fff;
        }

        /* ── MAIN ── */
        .main-content { margin-left: 260px; flex: 1; padding: 0; }
        .topbar {
            background: white;
            padding: 15px 25px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .content-area { padding: 25px; }

        /* ── COMPOSANTS ── */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .card-header { border-radius: 12px 12px 0 0 !important; border-bottom: 1px solid rgba(0,0,0,0.05); }
        .stat-card { border-radius: 12px; padding: 20px; color: white; }
        .badge-statut { font-size: 0.8rem; padding: 5px 10px; border-radius: 20px; }
        .table thead th { background: #f8f9fa; border: none; font-weight: 600; color: #495057; }
        .btn { border-radius: 8px; }
        .alert { border-radius: 10px; border: none; }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── SIDEBAR ── --}}
<div class="sidebar">

    {{-- Brand --}}
    <div class="brand">
        <i class="bi bi-shop me-2"></i> Restaurant
        <div style="font-size:0.75rem; font-weight:normal; color:rgba(255,255,255,0.5)">
            {{ auth()->user()->role?->nom }}
        </div>
    </div>

    {{-- Navigation scrollable --}}
    <div class="nav-scroll">
        <nav class="mt-2">
            @include('layouts.sidebar')
        </nav>
    </div>

    {{-- Profil fixe en bas --}}
    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2" style="min-width:0">
            <div class="user-avatar">
                <i class="bi bi-person"></i>
            </div>
            <div style="min-width:0; flex:1">
                <div class="user-name">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</div>
                <div class="user-email">{{ auth()->user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
            </button>
        </form>
    </div>

</div>

{{-- ── CONTENU PRINCIPAL ── --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar">
        <h5 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">
                {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
        </div>
    </div>

    {{-- Alertes --}}
    <div class="content-area pb-0">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Contenu page --}}
    <div class="content-area">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>