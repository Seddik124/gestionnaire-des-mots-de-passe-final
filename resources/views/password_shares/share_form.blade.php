@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Partager le mot de passe</h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Partagez le mot de passe de <strong>{{ $application->nom }}</strong> avec un autre utilisateur
                    </p>
                </div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="ri-arrow-left-line mr-2"></i>
                    Retour au dashboard
                </a>
            </div>
        </div>

        <!-- Informations de l'application -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Application à partager</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nom</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $application->nom }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Type</label>
                    <p class="mt-1 text-sm text-gray-900">{{ ucfirst($application->type) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Identifiant</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $application->identifiant ?: 'Non spécifié' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $application->categorie }}</p>
                </div>
            </div>
        </div>

        <!-- Formulaire de partage -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Détails du partage</h3>

            <form method="POST" action="{{ route('password_shares.share', $application->id) }}">
                @csrf

                <!-- Utilisateur à partager avec -->
                <div class="mb-6">
                    <label for="shared_with_user_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Utilisateur à partager avec
                    </label>
                    <select name="shared_with_user_id" id="shared_with_user_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                        <option value="">-- Choisir un utilisateur --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('shared_with_user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->first_name }} {{ $user->last_name }} ({{ $user->login }})
                            </option>
                        @endforeach
                    </select>
                    @error('shared_with_user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Message optionnel -->
                <div class="mb-6">
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                        Message (optionnel)
                    </label>
                    <textarea name="message" id="message" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm" placeholder="Ajoutez un message pour expliquer le contexte du partage...">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Expiration -->
                <div class="mb-6">
                    <div class="flex items-center mb-4">
                        <input type="checkbox" name="has_expiration" id="has_expiration" value="1" {{ old('has_expiration') ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="has_expiration" class="ml-2 block text-sm text-gray-900">
                            Définir une date d'expiration
                        </label>
                    </div>

                    <div id="expiration_fields" class="hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                           <div>
    <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">
        Date et heure d'expiration
    </label>
    <input type="datetime-local"
           name="expires_at"
           id="expires_at"
           value="{{ old('expires_at') }}"
           min="{{ now()->format('Y-m-d\TH:i') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
    @error('expires_at')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">
                            Le partage sera automatiquement désactivé à cette date et heure.
                        </p>
                    </div>
                </div>

                <!-- Erreurs générales -->
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Boutons -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        Annuler
                    </a>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
    <i class="ri-share-line mr-2"></i>
    Partager le mot de passe
</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hasExpirationCheckbox = document.getElementById('has_expiration');
    const expirationFields = document.getElementById('expiration_fields');
    const expiresAtInput = document.getElementById('expires_at');
    const expiresTimeInput = document.getElementById('expires_time');

    // Définir la date minimale à aujourd'hui
    const today = new Date().toISOString().split('T')[0];
    expiresAtInput.min = today;

    // Gérer l'affichage des champs d'expiration
    function toggleExpirationFields() {
        if (hasExpirationCheckbox.checked) {
            expirationFields.classList.remove('hidden');
        } else {
            expirationFields.classList.add('hidden');
        }
    }

    hasExpirationCheckbox.addEventListener('change', toggleExpirationFields);
    toggleExpirationFields(); // État initial

    // Combiner date et heure pour l'envoi
    document.querySelector('form').addEventListener('submit', function(e) {
        if (hasExpirationCheckbox.checked && expiresAtInput.value && expiresTimeInput.value) {
            const dateTime = expiresAtInput.value + ' ' + expiresTimeInput.value + ':00';
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'expires_at';
            hiddenInput.value = dateTime;
            this.appendChild(hiddenInput);
        }
    });
});
</script>
@endsection
