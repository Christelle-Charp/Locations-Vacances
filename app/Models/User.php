<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public const ROLE_ADMIN = 0;
    public const ROLE_PROPRIETAIRE = 2;
    public const ROLE_VACANCIER = 1;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    
    /**
     * Role afficher proprietaire à la place de 1 et vacancier à la place de 2
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role){
            self:: ROLE_PROPRIETAIRE => 'propriétaire',
            self:: ROLE_VACANCIER => 'vacancier',
            default => 'inconnu',
        };
    }

    /**
     * Role: Rendre true si l'utilisateur connecté est un proprietraire
     */
    public function isProprietaire(): bool
    {
        return $this->role === self::ROLE_PROPRIETAIRE;
    }

    /**
     * Role: Rendre true si l'utilisateur connecté est un vacancier
     */
    public function isVacancier(): bool
    {
        return $this->role === self::ROLE_VACANCIER;
    }

    /**
     * Role: Rendre true si l'utilisateur connecté est un admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Role: indique la relation OneToManyy avec la class Property
     */
    public function properties()
    {
        return $this->hasMany(Property::class);
    }

}
