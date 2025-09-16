<div class="p-6 space-y-10">

    {{-- SECTION 1 : Réservations reçues --}}
    <section>
        <h2 class="text-xl font-bold mb-4">Réservations reçues</h2>
        {{-- Filtres --}}
        <div class="mb-4 flex flex-col md:flex-row gap-4">
            <form wire:submit.prevent="applyFilters" class="flex gap-4">
                <input type="date" wire:model="filterDate" class="px-3 py-2 border rounded-md w-full" />
                <input type="text" wire:model="filterProperty" placeholder="Nom de la propriété" class="px-3 py-2 border rounded-md w-full" />
                <button type="submit" class="primary-btn">Rechercher</button>
            </form>

        </div>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Propriété</th>
                        <th class="px-4 py-2 text-left">Client</th>
                        <th class="px-4 py-2 text-left">Dates</th>
                        <th class="px-4 py-2 text-left">Montant</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receivedBookings as $booking)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $booking->property->name }}</td>
                            <td class="px-4 py-2">{{ $booking->user->name }}</td>
                            <td class="px-4 py-2">
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-2">
                                {{ number_format($booking->getTotalAmountResa(), 2, ',', ' ') }} €
                            </td>

                            <td class="px-4 py-2">
                                <a href="{{ route('bookings.recap', $booking->id) }}"
                                   class="secondary-btn">
                                    Voir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-2 text-center text-gray-500">Aucune réservation reçue.</td></tr>
                    @endforelse
                </tbody>
                {{-- Footer avec total --}}
                @if($receivedBookings->isNotEmpty())
                    <tfoot class="bg-gray-50 font-bold">
                        <tr>
                            <td colspan="3" class="px-4 py-2 text-right">Total :</td>
                            <td class="px-4 py-2">{{ number_format($totalResa, 2, ',', ' ') }} €</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif

            </table>
        </div>
    </section>

    {{-- SECTION 2 : Mes réservations en tant que vacancier --}}
    <section>
        <h2 class="text-xl font-bold mb-4">Mes réservations en tant que vacancier</h2>
        @livewire('guest-bookings')
    </section>

    {{-- SECTION 3 : Gestion des propriétés --}}
    <section>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Mes propriétés</h2>
            <a href="{{ route('properties.create') }}"
               class="primary-btn">
                + Ajouter une propriété
            </a>
        </div>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Nom</th>
                        <th class="px-4 py-2 text-left">Ville</th>
                        <th class="px-4 py-2 text-left">Prix/nuit</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myProperties as $property)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $property->name }}</td>
                            <td class="px-4 py-2">{{ $property->city }}</td>
                            <td class="px-4 py-2">{{ $property->price_per_night }} €</td>
                            <td class="px-4 py-2 flex space-x-2">
                                <a href="{{ route('properties.edit', $property->id) }}"
                                   class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('properties.destroy', $property->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-2 text-center text-gray-500">Aucune propriété.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
