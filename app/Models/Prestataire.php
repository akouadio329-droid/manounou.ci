<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestataire extends Model
{
    /** @use HasFactory<\Database\Factories\PrestataireFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'prenoms',
        'telephone',
        'type_service',
        'ville',
        'quartier',
        'experience_annees',
        'tarif_montant',
        'tarif_periode',
        'description',
        'cv_path',
        'photo_path',
        'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    public function noteMoyenne(): ?float
    {
        return $this->avis()->avg('note');
    }

    public function nombreAvis(): int
    {
        return $this->avis()->count();
    }

    public function tarifFormatte(): string
    {
        $suffixe = $this->tarif_periode === 'MENSUEL' ? 'mois' : 'j';

        return number_format($this->tarif_montant, 0, ',', ' ').' FCFA/'.$suffixe;
    }
}
