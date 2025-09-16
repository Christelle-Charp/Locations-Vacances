<section class="p-6">
    <h1 class="text-2xl font-bold mb-6">Propriétés à louer</h2>

    {{-- Formulaire de recherche --}}
    <form wire:submit.prevent="search" class="mb-8 grid grid-cols-1 md:grid-cols-5 gap-4">
        @csrf

        <div>
            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
            <input type="text" wire:model="city" id="city" placeholder="Ex: Lyon" class="border rounded px-4 py-2 w-full">
        </div>

        <div>
            <label for="max_price" class="block text-sm font-medium text-gray-700 mb-1">Prix maximum (€)</label>
            <input type="number" wire:model="maxPrice" id="max_price" placeholder="Ex: 150" class="border rounded px-4 py-2 w-full">
        </div>

        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Date d'arrivée</label>
            <input type="date" wire:model="startDate" id="start_date" class="border rounded px-4 py-2 w-full">
        </div>

        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Date de départ</label>
            <input type="date" wire:model="endDate" id="end_date" class="border rounded px-4 py-2 w-full">
        </div>

        <div class="flex items-end">
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded w-full">
                Rechercher
            </button>
        </div>


    </form>

    @if(isset($message))
        <div class="text-red-600 font-semibold mb-4">
            {{ $message }}
        </div>
    @endif


    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($properties as $property)
            <div class="bg-white p-4 rounded shadow">
                <img src="{{ $property->image }}" alt="{{ $property->name }}" class="w-full h-48 object-cover mb-2">
                <h3 class="text-lg font-semibold">{{ $property->name }}</h3>
                <p class="text-gray-600">{{ $property->city }}</p>
                <p class="text-indigo-600 font-bold mt-2">{{ $property->price_per_night }} € / nuit</p>
                <a href="{{ route('properties.show', $property->id) }}" class="text-blue-500 hover:underline mt-2 inline-block">Voir plus</a>
            </div>
        @endforeach
    </div>
</section>
