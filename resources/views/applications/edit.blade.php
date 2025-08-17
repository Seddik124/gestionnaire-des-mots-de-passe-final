@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Modifier l'application</h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Modifiez les informations de <strong>{{ $app->nom }}</strong>
                    </p>
                </div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="ri-arrow-left-line mr-2"></i>
                    Retour au dashboard
                </a>
            </div>
        </div>

        <!-- Formulaire d'édition -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <form method="POST" action="{{ route('applications.update', $app->id) }}" id="editAppForm">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Type d'application -->
                    <div class="md:col-span-2">
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type d'application</label>
                        <select name="type" id="type" required onchange="adjustForm()" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                            <option value="server" {{ $app->type === 'server' ? 'selected' : '' }}>Serveur</option>
                            <option value="application" {{ $app->type === 'application' ? 'selected' : '' }}>Application</option>
                            <option value="website" {{ $app->type === 'website' ? 'selected' : '' }}>Site web</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nom -->
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom', $app->nom) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                        @error('nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Catégorie -->
                    <div class="relative">
    <select name="categorie" id="categorie" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md appearance-none">
                             <option value="">-- Sélectionnez une catégorie --</option>
                             <option value="Développement" {{ old('categorie', $app->categorie) == 'Développement' ? 'selected' : '' }}>Développement</option>
                             <option value="Test" {{ old('categorie', $app->categorie) == 'Test' ? 'selected' : '' }}>Test</option>
                             <option value="Production" {{ old('categorie', $app->categorie) == 'Production' ? 'selected' : '' }}>Production</option>
                        </select>
    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
        <i class="ri-arrow-down-s-line"></i>
    </div>
</div>

                    <!-- Identifiant -->
                    <div>
                        <label for="identifiant" class="block text-sm font-medium text-gray-700 mb-2">Identifiant</label>
                        <input type="text" name="identifiant" id="identifiant" value="{{ old('identifiant', $app->identifiant) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                        @error('identifiant')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div>
                        <label for="mot_de_passe" class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                        <div class="relative">
                            <input type="password" name="mot_de_passe" id="mot_de_passe" value="{{ old('mot_de_passe', $app->mot_de_passe) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm pr-10">
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i class="ri-eye-line text-gray-400 hover:text-gray-600" id="passwordToggleIcon"></i>
                            </button>
                        </div>
                        @error('mot_de_passe')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champs spécifiques au type -->
                    <div id="dynamicFields" class="md:col-span-2">
                        <!-- Les champs spécifiques seront injectés ici via JavaScript -->
                    </div>
                </div>

                <!-- Erreurs générales -->
                @if($errors->any())
                    <div class="mt-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Boutons -->
                <div class="mt-8 flex justify-end space-x-3">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        Annuler
                    </a>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="ri-save-line mr-2"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les champs dynamiques
    adjustForm();

    // Remplir les champs avec les valeurs existantes
    fillDynamicFields();
});

function togglePasswordVisibility() {
    const passwordInput = document.getElementById('mot_de_passe');
    const icon = document.getElementById('passwordToggleIcon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.className = 'ri-eye-off-line text-gray-400 hover:text-gray-600';
    } else {
        passwordInput.type = 'password';
        icon.className = 'ri-eye-line text-gray-400 hover:text-gray-600';
    }
}

function adjustForm() {
    const type = document.getElementById('type').value;
    const container = document.getElementById('dynamicFields');
    container.innerHTML = '';

    if(type === 'server') {
        container.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="ip" class="block text-sm font-medium text-gray-700 mb-2">IP</label>
                    <input type="text" name="ip" id="ip" value="{{ old('ip', $app->ip) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                <div>
                    <label for="port" class="block text-sm font-medium text-gray-700 mb-2">Port</label>
                    <input type="text" name="port" id="port" value="{{ old('port', $app->port) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                <div>
                    <label for="environnement" class="block text-sm font-medium text-gray-700 mb-2">Environnement</label>
                    <select name="environnement" id="environnement" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                        <option value="prod" {{ $app->environnement === 'prod' ? 'selected' : '' }}>Production</option>
                        <option value="dev" {{ $app->environnement === 'dev' ? 'selected' : '' }}>Développement</option>
                        <option value="test" {{ $app->environnement === 'test' ? 'selected' : '' }}>Test</option>
                    </select>
                </div>
            </div>
        `;
    } else if(type === 'website') {
        container.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="url" class="block text-sm font-medium text-gray-700 mb-2">URL</label>
                    <input type="url" name="url" id="url" value="{{ old('url', $app->url) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                <div>
                    <label for="cms" class="block text-sm font-medium text-gray-700 mb-2">CMS</label>
                    <input type="text" name="cms" id="cms" value="{{ old('cms', $app->cms) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>

            </div>
        `;
    } else if(type === 'application') {
        container.innerHTML = `
            <div>
                <label for="type_detail" class="block text-sm font-medium text-gray-700 mb-2">Type détail</label>
                <input type="text" name="type_detail" id="type_detail" value="{{ old('type_detail', $app->type_detail) }}" placeholder="ex: FTP, SSH" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
        `;
    }
}

function fillDynamicFields() {
    // Cette fonction sera appelée après adjustForm() pour remplir les champs avec les valeurs existantes
    // Les valeurs sont déjà incluses dans le HTML généré par Blade
}
</script>
@endsection
