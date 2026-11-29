<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'matricule',
        'filiere_id',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function isExterne(): bool
    {
        return $this->role === 'externe';
    }

    public function filiere(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Filiere::class);
    }
    // Relations
    public function memoires()
    {
        return $this->hasMany(Memoire::class, 'etudiant_id');
    }

    public function memoiresEncadres()
    {
        return $this->hasMany(Memoire::class, 'encadreur_id');
    }

    public function memoiresBinome()
    {
        return $this->belongsToMany(Memoire::class, 'memoire_etudiant')
                    ->withPivot('est_soumetteur')
                    ->withTimestamps();
    }

    public function binomes()
    {
        return Binome::where('etudiant1_id', $this->id)
                     ->orWhere('etudiant2_id', $this->id)
                     ->get();
    }

    public function validations()
    {
        return $this->hasMany(\App\Models\Validation::class, 'validateur_id');
    }

    // Helpers de rôle
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }
    public function isValidateur(): bool
    {
        return $this->role === 'validateur';
    }
    public function isEncadreur(): bool
    {
        return $this->role === 'encadreur';
    }
    public function isLecteur(): bool
    {
        return $this->role === 'lecteur';
    }
}
