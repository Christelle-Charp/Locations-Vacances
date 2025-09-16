<section class="p-6">
    <h1 class="text-2xl text-primary font-bold mb-4">{{ $property->name }}</h2>

    <img src="{{ $property->image }}" alt="{{ $property->name }}" class="w-full h-64 object-cover mb-4 rounded">

    <p class="text-gray-700 mb-2"><strong>Ville :</strong> {{ $property->city }}</p>
    <p class="text-gray-700 mb-2"><strong>Description :</strong> {{ $property->description }}</p>
    <p class="text-indigo-600 font-bold mb-4"><strong>Prix :</strong> {{ $property->price_per_night }} € / nuit</p>

    <h3 class="text-xl font-semibold mt-6 mb-2">Calendrier des disponibilités</h3>

    <div id="calendar" class="mb-6 flex justify-center"></div>

    @if($isAuthenticated)
        @livewire('booking-form', ['propertyId' => $property->id])
    @else
        <div class="mt-12 flex justify-center">
            <a href="{{ route('login') }}"
            class="primary-btn">
                Se connecter pour réserver
            </a>
        </div>
    @endif

    <script>
        window.reservedDates = @json($reservedDates);
    </script>

    @vite(['resources/js/reservation.js'])
</section>
