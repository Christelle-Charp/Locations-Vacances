<?php

namespace App\Livewire;



use App\Models\Booking;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class GuestBookings extends Component
{
    use WithPagination;

    
    public $searchDate = '';

    protected $paginationTheme = 'tailwind'; 

    public function updating($property)
    {
        $this->resetPage();
    }

    public function applyFilters()
    {
        // Cette méthode ne fait rien de spécial, mais le simple fait de l'appeler
        // déclenche un render() avec les nouvelles valeurs
    }

    public function deleteBooking($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
        $booking->delete();

    }

    public function render()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->when($this->searchDate, fn($q) => $q->whereDate('start_date', $this->searchDate))
            ->latest()
            ->paginate(10);

        return view('livewire.guest-bookings', compact('bookings'))
            ->layout('layouts.app');
    }
}
