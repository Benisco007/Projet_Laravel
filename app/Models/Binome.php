<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Binome extends Model
{
    protected $fillable = ['etudiant1_id', 'etudiant2_id', 'annee_academique'];

    public function etudiant1()
    {
        return $this->belongsTo(User::class, 'etudiant1_id');
    }

    public function etudiant2()
    {
        return $this->belongsTo(User::class, 'etudiant2_id');
    }

    // Vérifie si deux étudiants sont binômes (dans n'importe quel ordre)
    public static function sontBinomes(int $id1, int $id2): bool
    {
        return static::where(function ($q) use ($id1, $id2) {
            $q->where('etudiant1_id', $id1)->where('etudiant2_id', $id2);
        })->orWhere(function ($q) use ($id1, $id2) {
            $q->where('etudiant1_id', $id2)->where('etudiant2_id', $id1);
        })->exists();
    }

    // Retourne le partenaire d'un étudiant donné
    public static function getPartenaire(int $userId): ?User
    {
        $binome = static::where('etudiant1_id', $userId)
                        ->orWhere('etudiant2_id', $userId)
                        ->latest()
                        ->first();

        if (!$binome) {
            return null;
        }

        return $binome->etudiant1_id === $userId
            ? $binome->etudiant2
            : $binome->etudiant1;
    }
}
