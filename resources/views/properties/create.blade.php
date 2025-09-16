{{-- Temmplate pour la creation de propriété --}}
<x-app-layout>
    <div class="p-6 space-y-10">
        <h1 class="text-2xl font-bold mb-6">Ajouter une propriété</h1>

        <form method="POST" action="{{ route('properties.store') }}" class="space-y-4">
            @include('properties._form', ['submitLabel' => 'Créer'])
        </form>
    </div>
</x-app-layout>