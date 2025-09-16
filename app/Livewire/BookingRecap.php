<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;

class BookingRecap extends Component
{
    public Booking $booking;

    public function mount(Booking $booking)
    {
        $this->booking = $booking->load(['property', 'user']);
    }

    public function render()
    {
        return view('livewire.booking-recap')->layout('layouts.app');
    }

}
