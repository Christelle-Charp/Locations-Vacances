<div class="p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Détail de la réservation</h1>
    <p><strong>Propriété :</strong> {{ $booking->property->name }}</p>
    <p><strong>Client :</strong> {{ $booking->user->name }}</p>
    <p><strong>Dates :</strong> {{ $booking->start_date }} - {{ $booking->end_date }}</p>
    <p><strong>Montant total :</strong> {{ number_format($booking->getTotalAmountResa(), 2, ',', ' ') }}</p>
</div>

