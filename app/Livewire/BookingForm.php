<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class BookingForm extends Component
{
    public $propertyId;
    public $startDate;
    public $endDate;
    public $guests;

    public $reservationDone = false;

    /**
     * Methode d'inialisation qui se lance automatiquement, qui recoit les parametres du template
     * Vérifie si l'utilisateur est connecté. Si pas le cas, empeche la réservation
     * Parametre:
     *      l'id de la propriété
     * Effet :
     *     Initialise la propriété $propertyId du composant avec la valeur reçue.
     */
    public function mount($propertyId)
    {
        if (!Auth::check()) {
            abort(403, 'Vous devez être connecté pour réserver.');
        }

        $this->propertyId = $propertyId;
    }

    public $lastReservation = null;
    /**
     * Rôle : Valide les données du formulaire et enregistre une réservation dans la base de données.
     * Vérifie qu'aucune réservation existante ne chevauche les dates sélectionnées,
     * sauf si le jour de départ correspond au jour d'arrivée d'une autre réservation (et inversement).
     *
     * Paramètre : Aucun
     * Effets :
     *   - Crée une réservation si les données sont valides et disponibles
     *   - Émet un événement Livewire pour mettre à jour le calendrier
     *   - Affiche un message de confirmation
     *   - Réinitialise les champs du formulaire
     */
    public function submit()
    {
        // Validation des données saisies
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate',
            'guests' => 'required|integer|min:1',
        ]);

        // Vérification des chevauchements de réservation
        $overlap = Booking::where('property_id', $this->propertyId)
            ->where(function ($query) {
                $query->whereBetween('start_date', [$this->startDate, $this->endDate])
                    ->orWhereBetween('end_date', [$this->startDate, $this->endDate])
                    ->orWhere(function ($q) {
                        $q->where('start_date', '<=', $this->startDate)
                            ->where('end_date', '>=', $this->endDate);
                    });
            })
            ->whereNot(function ($query) {
                // Autorise les cas où le jour de départ est égal au jour d'arrivée suivant
                $query->where('end_date', $this->startDate)
                    ->orWhere('start_date', $this->endDate);
            })
            ->exists();

        if ($overlap) {
            $this->addError('startDate', 'Les dates sélectionnées chevauchent une réservation existante.');
            return;
        }
        //Calcule du prix:
        $days = (new \DateTime($this->endDate))->diff(new \DateTime($this->startDate))->days + 1;
        $property = Property::find($this->propertyId);
        $totalPrice = $days * $property->price_per_night;

        // Création de la réservation
        Booking::create([
            'property_id' => $this->propertyId,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'guests' => $this->guests,
            'user_id' => Auth::id(),
        ]);

        // Mise à jour du récap
        $this->lastReservation = [
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'guests' => $this->guests,
            'price' => $totalPrice,
        ];

        $this->reservationDone = true;

        // Mise à jour du calendrier via événement Livewire
        $this->dispatch([
            'browser-event' => 'reservationCreated',
            'data' => [
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'guests' => $this->guests,
                'price' => $totalPrice,
            ],
        ]);

        // Message de confirmation
        session()->flash('success', 'Réservation enregistrée avec succès !');

        // Réinitialisation du formulaire
        $this->reset(['startDate', 'endDate', 'guests']);
    }


    /**
     * Fonction obligatoire
     * Role: Indiquer la vue a injecter dans le template
     */
    public function render()
    {
        return view('livewire.booking-form');
    }


}
