

<div>
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-md mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(!$reservationDone)
        <form wire:submit.prevent="submit" class="bg-white shadow-md rounded-lg p-6 space-y-6 border border-gray-200">
            <div>
                <label for="startDate" class="block text-sm font-semibold text-gray-700 mb-1">Date de début</label>
                <input type="date" id="startDate" wire:model="startDate"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('startDate')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="endDate" class="block text-sm font-semibold text-gray-700 mb-1">Date de fin</label>
                <input type="date" id="endDate" wire:model="endDate"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('endDate')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="guests" class="block text-sm font-semibold text-gray-700 mb-1">Nombre de personnes</label>
                <input type="number" id="guests" wire:model="guests" min="1"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('guests')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="text-right">
                <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                    Réserver
                </button>
            </div>
        </form>
    @endif
    
    @if ($lastReservation)
    <div class="mt-4 p-4 bg-green-100 border border-green-400 rounded">
        <h3 class="text-lg font-semibold mb-2">Récapitulatif de la réservation</h3>
        <p><strong>Dates :</strong> {{ $lastReservation['startDate'] }} → {{ $lastReservation['endDate'] }}</p>
        <p><strong>Nombre de personnes :</strong> {{ $lastReservation['guests'] }}</p>
        <p><strong>Prix total :</strong> {{ number_format($lastReservation['price'], 2) }} €</p>
    </div>
    @endif
</div>


