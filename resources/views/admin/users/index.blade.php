@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('page-title', 'Gestion des Utilisateurs')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    .table thead th {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
        color: #9ca3af; border-bottom: 1px solid #f3f4f6; padding: 12px 20px; background: #fafafa;
    }
    .table tbody td {
        padding: 14px 20px; vertical-align: middle; border-bottom: 1px solid #f9fafb;
        font-size: 0.88rem; color: #374151;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr { transition: background 0.15s; }
    .table tbody tr:hover td { background: #f8f9ff; }

    .user-nom { font-weight: 700; color: #111827; font-size: 0.9rem; }
    .user-email { font-size: 0.82rem; color: #6b7280; }
    .user-tel { font-size: 0.82rem; color: #6b7280; }

    .badge-role {
        background: #eef2ff; color: #4f46e5; font-size: 0.72rem;
        font-weight: 700; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; border-radius: 8px; font-weight: 600;
        font-size: 0.82rem; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

    .btn-edit {
        width: 32px; height: 32px; border-radius: 8px;
        border: 1px solid #fde68a; background: #fffbeb; color: #d97706;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; transition: all 0.15s; text-decoration: none;
    }
    .btn-edit:hover { background: #f59e0b; border-color: #f59e0b; color: #fff; }

    .btn-del {
        width: 32px; height: 32px; border-radius: 8px;
        border: 1px solid #e5e7eb; background: #fff; color: #6b7280;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; transition: all 0.15s; cursor: pointer;
    }
    .btn-del:hover { background: #fff5f5; border-color: #ef4444; color: #ef4444; }

    .empty-state { padding: 64px 24px; text-align: center; }
    .empty-state .empty-icon {
        width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin: 0 auto 20px; color: #d1d5db;
    }
    .empty-state h6 { font-weight: 700; color: #111827; margin-bottom: 6px; }
    .empty-state p { color: #6b7280; font-size: 0.88rem; margin-bottom: 20px; }

    .card-footer {
        background: #fafafa !important;
        border-top: 1px solid #f0f0f0;
        border-radius: 0 0 14px 14px !important;
        padding: 12px 20px;
    }
</style>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="bi bi-people me-2 text-primary"></i>Liste des utilisateurs
        </h6>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i> Nouvel utilisateur
        </a>
    </div>

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td><span class="user-nom">{{ $user->prenom }} {{ $user->nom }}</span></td>
                    <td><span class="user-email"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</span></td>
                    <td><span class="user-tel"><i class="bi bi-telephone me-1"></i>{{ $user->telephone }}</span></td>
                    <td><span class="badge-role">{{ $user->role?->nom }}</span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-del">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-people"></i></div>
                            <h6>Aucun utilisateur pour le moment</h6>
                            <p>Les utilisateurs créés apparaîtront ici.</p>
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus me-1"></i> Nouvel utilisateur
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $users->links() }}
    </div>
</div>

@endsection