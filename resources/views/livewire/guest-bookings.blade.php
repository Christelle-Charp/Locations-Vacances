<div class="p-6 bg-white rounded-lg shadow-md">
    <div class="filters mb-6 flex flex-col md:flex-row md:items-center md:gap-4">
        <form wire:submit.prevent="applyFilters" class="flex gap-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Filtrer par date</label>
            <input type="date" wire:model="searchDate" class="px-3 py-2 border rounded-md w-full" />
            <button type="submit" class="primary-btn">Rechercher</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-md">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Propriété</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Date d'arrivée</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Date de départ</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Nombre de voyageurs</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-2 text-sm text-gray-800">{{ $booking->property->name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-800">{{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-sm text-gray-800">{{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-sm text-gray-800">{{ $booking->guests }}</td>
                        <td class="px-4 py-2 flex space-x-2">
                            {{-- Bouton voir la propriété --}}
                            <a href="{{ route('properties.show', $booking->property->id) }}"
                            class="secondary-btn">
                                Voir
                            </a>

                            {{-- Bouton supprimer --}}
                            <button wire:click="deleteBooking({{ $booking->id }})"
                                    class="px-3 py-1 text-sm text-white bg-red-600 hover:bg-red-700 rounded-md transition">
                                Supprimer
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">Aucune réservation trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
