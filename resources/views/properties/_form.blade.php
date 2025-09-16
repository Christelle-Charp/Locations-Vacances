@csrf

{{-- Nom --}}
<div>
    <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
    <input type="text" name="name" id="name"
           value="{{ old('name', $property->name ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
</div>

{{-- Description --}}
<div>
    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
    <textarea name="description" id="description" rows="5" required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
              placeholder="Décrivez votre propriété...">{{ old('description', $property->description ?? '') }}</textarea>
</div>


{{-- Ville --}}
<div>
    <label for="city" class="block text-sm font-medium text-gray-700">Ville</label>
    <input type="text" name="city" id="city"
           value="{{ old('city', $property->city ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
</div>

{{-- Prix par nuit --}}
<div>
    <label for="price_per_night" class="block text-sm font-medium text-gray-700">Prix par nuit (€)</label>
    <input type="number" step="0.01" name="price_per_night" id="price_per_night"
           value="{{ old('price_per_night', $property->price_per_night ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
</div>

{{-- URL de l'image --}}
<div>
    <label for="image_url" class="block text-sm font-medium text-gray-700">URL de l'image</label>
    <input type="url" name="image" id="image"
           value="{{ old('image', $property->image ?? '') }}"
           placeholder="https://exemple.com/image.jpg"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
</div>


{{-- Bouton --}}
<div class="flex items-center gap-12 mt-6 justify-center w-full">
    <button type="submit"
            class="primary-btn">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:underline">Annuler</a>
</div>