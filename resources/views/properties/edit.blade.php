<x-app-layout>
    <div class="p-6 space-y-10">
        <h1 class="text-2xl font-bold mb-6">Modifier la propriété</h1>

        <form method="POST" action="{{ route('properties.update', $property->id) }}" class="space-y-4">
            @method('PUT')
            @include('properties._form', ['submitLabel' => 'Mettre à jour'])
        </form>
    </div>
    
</x-app-layout>