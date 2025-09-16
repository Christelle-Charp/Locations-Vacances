<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Property;

class Home extends Component
{
    public $city = '';
    public $maxPrice = '';
    public $startDate = '';
    public $endDate = '';
    public $message = null;

    public function search()
    {
        // Ne rien mettre ici si toute la logique est déjà dans render()
        // Livewire va juste rafraîchir le composant
    }


    public function render()
    {
        $query = Property::query();

        if ($this->city) {
            $query->where('city', 'like', '%' . $this->city . '%');
        }

        if ($this->maxPrice) {
            $query->where('price_per_night', '<=', $this->maxPrice);
        }

        $properties = $query->get();

        if ($this->startDate && $this->endDate) {
            $properties = $properties->filter(function ($property) {
                return $property->isAvailableFor($this->startDate, $this->endDate);
            });
        }

        if ($properties->isEmpty()) {
            $this->message = "Aucune propriété ne correspond à vos critères.";
        } else {
            $this->message = null;
        }

        return view('livewire.home', compact('properties'))->layout('layouts.app');
    }


}
