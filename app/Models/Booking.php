<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    //Liste des champs présents dans la base de données remplissables

    protected $fillable = [
        'user_id',
        'property_id',
        'start_date',
        'end_date',
        'guests'
    ];

    /**
     * Role: indique la relation ManytoOne avec Property
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Role: indique la relation ManytoOne avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculer le montant de la réservation
     */
    public function getTotalAmountResa()
    {
        $nights = \Carbon\Carbon::parse($this->start_date)
            ->diffInDays(\Carbon\Carbon::parse($this->end_date));

        return $nights * $this->property->price_per_night;
    }

}
