<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Property extends Model
{
    use HasFactory;


    //Liste des champs présents dans la base de données remplissables

    protected $fillable = [
        'name',
        'city',
        'description',
        'price_per_night',
        'user_id',
        'image',
    ];

    /**
     * Role: indique la relation ManytoOne avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Role: indique la relation OneToManyy avec la class Bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }


    /**
     * Role: vérifier si une propriété est disponible au dates demandées
     * Parametre: 
     *  $start: date de début
     *  $end: date de fin
     * Retour: True si dispo sinon false.
     */
    public function isAvailableFor($start, $end): bool
    {
        //Je récupère les réservations de la propriété
        $hasConflict = $this->bookings()
            //Je filtre les celles qui chevauchent les dates demandées
            ->where(function ($query) use ($start, $end) {
                //La réservation commence pendant la période demandée
                $query->whereBetween('start_date', [$start, $end])
                    //La réservation se termine pendant la période demandée
                    ->orWhereBetween('end_date', [$start, $end])
                    //La réservation est sur la meme période demandée
                    ->orWhere(function ($q) use ($start, $end) {
                        $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                    });
            })
            //Fonction qui retourne true s'il y a une réservation sur ces dates
            ->exists();

        return !$hasConflict;
        }


}
