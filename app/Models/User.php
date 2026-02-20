<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'roles_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'roles_id');
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'users_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'users_id');
    }

    public function hasRole(string $role): bool
    {
        return $this->role?->nom === $role;
    }

    public function isAdmin(): bool     { return $this->hasRole('Admin'); }
    public function isManager(): bool   { return $this->hasRole('Manager'); }
    public function isServeur(): bool   { return $this->hasRole('Serveur'); }
    public function isCuisinier(): bool { return $this->hasRole('Cuisinier'); }
    public function isLivreur(): bool   { return $this->hasRole('Livreur'); }
    public function isClient(): bool    { return $this->hasRole('Client'); }
}