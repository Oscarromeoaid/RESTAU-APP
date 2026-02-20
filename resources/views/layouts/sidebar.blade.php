@php $role = auth()->user()->role?->nom; @endphp

@if($role === 'Admin')
    <div class="nav-section">Principal</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-section">Gestion</div>
    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Utilisateurs
    </a>
    <a href="{{ route('admin.plats.index') }}" class="nav-link {{ request()->routeIs('admin.plats.*') ? 'active' : '' }}">
        <i class="bi bi-egg-fried"></i> Plats
    </a>
    <a href="{{ route('admin.tables.index') }}" class="nav-link {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Tables
    </a>

    <div class="nav-section">Opérations</div>
    <a href="{{ route('admin.commandes.index') }}" class="nav-link {{ request()->routeIs('admin.commandes.*') ? 'active' : '' }}">
        <i class="bi bi-bag"></i> Commandes
    </a>
    <a href="{{ route('admin.reservations.index') }}" class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Réservations
    </a>
    <a href="{{ route('admin.paiements.index') }}" class="nav-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
        <i class="bi bi-credit-card"></i> Paiements
    </a>

@elseif($role === 'Manager')
    <div class="nav-section">Principal</div>
    <a href="{{ route('manager.dashboard') }}" class="nav-link {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-section">Gestion</div>
    <a href="{{ route('manager.plats.index') }}" class="nav-link {{ request()->routeIs('manager.plats.*') ? 'active' : '' }}">
        <i class="bi bi-egg-fried"></i> Plats
    </a>
    <a href="{{ route('manager.tables.index') }}" class="nav-link {{ request()->routeIs('manager.tables.*') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Tables
    </a>

    <div class="nav-section">Opérations</div>
    <a href="{{ route('manager.commandes.index') }}" class="nav-link {{ request()->routeIs('manager.commandes.*') ? 'active' : '' }}">
        <i class="bi bi-bag"></i> Commandes
    </a>
    <a href="{{ route('manager.reservations.index') }}" class="nav-link {{ request()->routeIs('manager.reservations.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Réservations
    </a>
    <a href="{{ route('manager.paiements.index') }}" class="nav-link {{ request()->routeIs('manager.paiements.*') ? 'active' : '' }}">
        <i class="bi bi-credit-card"></i> Paiements
    </a>

@elseif($role === 'Serveur')
    <div class="nav-section">Principal</div>
    <a href="{{ route('serveur.dashboard') }}" class="nav-link {{ request()->routeIs('serveur.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-section">Opérations</div>
    <a href="{{ route('serveur.commandes.index') }}" class="nav-link {{ request()->routeIs('serveur.commandes.*') ? 'active' : '' }}">
        <i class="bi bi-bag"></i> Commandes
    </a>
    <a href="{{ route('serveur.reservations.index') }}" class="nav-link {{ request()->routeIs('serveur.reservations.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Réservations
    </a>
    <a href="{{ route('serveur.paiements.index') }}" class="nav-link {{ request()->routeIs('serveur.paiements.*') ? 'active' : '' }}">
        <i class="bi bi-credit-card"></i> Paiements
    </a>

@elseif($role === 'Cuisinier')
    <div class="nav-section">Principal</div>
    <a href="{{ route('cuisinier.dashboard') }}" class="nav-link {{ request()->routeIs('cuisinier.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-section">Cuisine</div>
    <a href="{{ route('cuisinier.commandes.index') }}" class="nav-link {{ request()->routeIs('cuisinier.commandes.*') ? 'active' : '' }}">
        <i class="bi bi-fire"></i> Commandes
    </a>

@elseif($role === 'Livreur')
    <div class="nav-section">Principal</div>
    <a href="{{ route('livreur.dashboard') }}" class="nav-link {{ request()->routeIs('livreur.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-section">Livraisons</div>
    <a href="{{ route('livreur.commandes.index') }}" class="nav-link {{ request()->routeIs('livreur.commandes.*') ? 'active' : '' }}">
        <i class="bi bi-truck"></i> Mes Livraisons
    </a>

@elseif($role === 'Client')
    <div class="nav-section">Principal</div>
    <a href="{{ route('client.dashboard') }}" class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
        <i class="bi bi-house"></i> Accueil
    </a>

    <div class="nav-section">Mes Données</div>
    <a href="{{ route('client.commandes.index') }}" class="nav-link {{ request()->routeIs('client.commandes.*') ? 'active' : '' }}">
        <i class="bi bi-bag"></i> Mes Commandes
    </a>
    <a href="{{ route('client.reservations.index') }}" class="nav-link {{ request()->routeIs('client.reservations.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Mes Réservations
    </a>
@endif