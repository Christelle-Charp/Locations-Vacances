<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;
use App\Models\Property;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class OwnerDashboard extends Component
{
    use WithPagination;

    public $filterDate = '';
    public $filterProperty = '';

    public function updating($field)
    {
        // Si on change un filtre, on peut réinitialiser la pagination si besoin
        $this->resetPage();
    }

    public function applyFilters()
    {
        // Cette méthode ne fait rien de spécial, mais le simple fait de l'appeler
        // déclenche un render() avec les nouvelles valeurs
    }


    public function render()
    {
        $ownerId = Auth::id();

        // Réservations reçues (pour ses propriétés)
        $receivedBookings = Booking::whereHas('property', function ($q) use ($ownerId) {
            $q->where('user_id', $ownerId);
        })
            ->when($this->filterDate, fn($q) => $q->whereDate('start_date','>=', $this->filterDate))
            ->when($this->filterProperty, fn($q) => $q->whereHas('property', fn($p) => $p->where('name', 'like', "%{$this->filterProperty}%")))
            ->with(['property', 'user'])
            ->latest()
            ->get();

        $totalResa = $receivedBookings->sum(fn($booking) => $booking->getTotalAmountResa());


        // Réservations faites en tant que vacancier
        $myBookings = Booking::where('user_id', $ownerId)
            ->with('property')
            ->latest()
            ->get();

        // Propriétés du propriétaire
        $myProperties = Property::where('user_id', $ownerId)->latest()->get();

        return view('livewire.owner-dashboard', compact('receivedBookings', 'myBookings', 'myProperties', 'totalResa'))
            ->layout('layouts.app');
    }
}

