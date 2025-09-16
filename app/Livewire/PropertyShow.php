<?php

namespace App\Livewire;

use App\Models\Property;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class PropertyShow extends Component
{
    public Property $property;
    public array $reservedDates = [];
    public bool $isAuthenticated;

    public function mount(Property $property)
    {
        $this->property = $property;
        $this->reservedDates = $property->bookings->map(function ($booking) {
            return [
                'start' => $booking->start_date,
                'end' => $booking->end_date,
            ];
        })->toArray();
        $this->isAuthenticated = Auth::check();
    }

    public function render()
    {
        return view('livewire.property-show')
            ->layout('layouts.app');
    }
}

