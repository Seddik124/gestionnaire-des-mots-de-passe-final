@extends('layouts.app')

@section('content')

<!-- Navigation -->
<nav class="bg-otc-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <i class="ri-shield-keyhole-line text-2xl text-otc-dark mr-3"></i>
                <h1 class="text-xl font-semibold text-otc-black">Gestionnaire de Mots de Passe</h1>
            </div>
            <div class="flex items-center space-x-4">
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-otc-black bg-otc-white hover:bg-otc-gray">
                    <i class="ri-admin-line mr-2"></i>
                    Dashboard Admin
                </a>
                @endif
                <button onclick="openProfileModal()" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-otc-black bg-otc-white hover:bg-otc-gray focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-otc-light">
                    <i class="ri-settings-3-line mr-2"></i>
                    Paramètres
                </button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <i class="ri-logout-box-r-line mr-2"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Contenu principal -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Notifications -->
    @if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <title>Close</title>
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ session('error') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <title>Close</title>
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    </div>
    @endif

    <!-- Section Statistiques -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Graphique sécurité des mots de passe -->
        <div class="bg-otc-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-otc-black mb-4 flex items-center">
                <i class="ri-shield-check-line text-otc-dark mr-2"></i>
                Sécurité des Mots de Passe
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="passwordChart"></canvas>
            </div>
        </div>

        <!-- Graphique types d'applications -->
        <div class="bg-otc-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-otc-black mb-4 flex items-center">
                <i class="ri-apps-line text-otc-dark mr-2"></i>
                Types d'Applications
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="typeChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Bouton Ajouter Application -->
    <div class="mb-6">
        <button onclick="openAddAppModal()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            <i class="ri-add-line mr-2"></i>
            Ajouter une Application
        </button>
    </div>
    <!-- Tableau des Applications -->
    <div class="bg-otc-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-otc-black">Mes Applications</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-otc-gray">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-otc-black uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-otc-black uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-otc-black uppercase tracking-wider">Sécurité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-otc-black uppercase tracking-wider">Mot de passe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-otc-black uppercase tracking-wider">Détails</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-otc-black uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-otc-white divide-y divide-gray-200">
                    @foreach ($apps as $app)
                    <tr class="hover:bg-otc-gray">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                                        <i class="ri-{{ $app->type === 'server' ? 'server-line' : ($app->type === 'website' ? 'global-line' : 'apps-line') }} text-otc-dark"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-otc-black">{{ $app->nom }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-otc-dark">
                                {{ ucfirst($app->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
    <div class="flex items-center space-x-2">
        @if($app->password_strength === 'fort')
            <i class="ri-shield-check-line text-green-500 text-lg"></i>
            <span class="text-sm font-medium text-green-600">Fort</span>
        @elseif($app->password_strength === 'moyen')
            <i class="ri-shield-star-line text-yellow-500 text-lg"></i>
            <span class="text-sm font-medium text-yellow-600">Moyen</span>
        @else
            <i class="ri-shield-cross-line text-red-500 text-lg"></i>
            <span class="text-sm font-medium text-red-600">Faible</span>
        @endif
    </div>
</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <span id="password-{{ $app->id }}" class="text-sm text-otc-black">••••••••</span>
                                <button onclick="togglePassword({{ $app->id }}, '{{ addslashes($app->mot_de_passe) }}')" class="text-gray-400 hover:text-otc-dark">
                                    <i class="ri-eye-line"></i>
                                </button>
                                <button onclick="copyToClipboard('{{ addslashes($app->mot_de_passe) }}')" class="text-gray-400 hover:text-otc-dark">
                                    <i class="ri-clipboard-line"></i>
                                </button>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($app->type === 'server')
                                {{ $app->ip }}:{{ $app->port }}
                            @elseif($app->type === 'website')
                                {{ $app->url }}
                            @else
                                {{ $app->type_detail }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('applications.edit', $app->id) }}" class="text-green-600 hover:text-green-900" title="Modifier">
                                    <i class="ri-edit-line"></i>
                                </a>
                                <a href="{{ route('password_shares.share_form', $app->id) }}" class="text-otc-light hover:text-otc-dark" title="Partager">
                                    <i class="ri-share-line"></i>
                                </a>
                                <button onclick="deleteApp({{ $app->id }})" class="text-red-600 hover:text-red-900" title="Supprimer">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tableau des Applications Partagées -->
    @if($sharedApps->count() > 0)
<div class="bg-otc-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mt-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-otc-black flex items-center">
            <i class="ri-share-line text-otc-light mr-2"></i>
            Applications Partagées avec Moi (Actives)
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-otc-black uppercase tracking-wider">Sécurité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mot de passe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Détails</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Partagé par</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($sharedApps->filter(function($share) {
    return $share->isActive();
}) as $share)
@php $application = $share->application; @endphp
                    <tr class="hover:bg-otc-gray">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                                        <i class="ri-{{ $application->type === 'server' ? 'server-line' : ($application->type === 'website' ? 'global-line' : 'apps-line') }} text-otc-light"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-otc-black">{{ $application->nom }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-otc-dark">
                                {{ ucfirst($application->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
    <div class="flex items-center space-x-2">
        @if($application->password_strength === 'fort')
            <i class="ri-shield-check-line text-green-500 text-lg"></i>
            <span class="text-sm font-medium text-green-600">Fort</span>
        @elseif($application->password_strength === 'moyen')
            <i class="ri-shield-star-line text-yellow-500 text-lg"></i>
            <span class="text-sm font-medium text-yellow-600">Moyen</span>
        @else
            <i class="ri-shield-cross-line text-red-500 text-lg"></i>
            <span class="text-sm font-medium text-red-600">Faible</span>
        @endif
    </div>
</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <span id="shared-password-{{ $application->id }}" class="text-sm text-otc-black">••••••••</span>
                                <button onclick="toggleSharedPassword({{ $application->id }}, '{{ addslashes($application->mot_de_passe) }}')" class="text-gray-400 hover:text-otc-dark">
                                    <i class="ri-eye-line"></i>
                                </button>
                                <button onclick="copyToClipboard('{{ addslashes($application->mot_de_passe) }}')" class="text-gray-400 hover:text-otc-dark">
                                    <i class="ri-clipboard-line"></i>
                                </button>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($application->type === 'server')
                                {{ $application->ip }}:{{ $app->port }}
                            @elseif($application->type === 'website')
                                {{ $application->url }}
                            @else
                                {{ $application->type_detail }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $share->sharedByUser->first_name }} {{ $share->sharedByUser->last_name }}
                            @if($share->message)
                                <div class="text-xs text-gray-400 mt-1">{{ $share->message }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
    @if($share->has_expiration && $share->expires_at)
        @if($share->isExpired())
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                <i class="ri-time-line mr-1"></i>
                Expiré le {{ $share->expires_at->format('d/m/Y H:i') }}
            </span>
        @else
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                <i class="ri-time-line mr-1"></i>
                Expire le {{ $share->expires_at->format('d/m/Y H:i') }}
            </span>
            <div class="text-xs text-gray-500 mt-1">
                ({{ $share->expires_at->diffForHumans() }})
            </div>
        @endif
    @else
        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
            <i class="ri-infinity-line mr-1"></i>
            Pas d'expiration
        </span>
    @endif
</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button onclick="copyToClipboard('{{ addslashes($app->mot_de_passe) }}')" class="text-otc-light hover:text-otc-dark" title="Copier le mot de passe">
                                    <i class="ri-clipboard-line"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

<!-- Modal Profil -->
<div id="profileModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Paramètres du Profil</h3>
                <button onclick="closeProfileModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="ri-close-line text-xl"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="space-y-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700">Prénom</label>
                        <input type="text" name="first_name" id="first_name" value="{{ auth()->user()->first_name }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700">Nom</label>
                        <input type="text" name="last_name" id="last_name" value="{{ auth()->user()->last_name }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
                        <input type="password" name="password" id="password" placeholder="Laisser vide pour ne pas changer" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <!-- Section 2FA -->
                    <div class="border-t pt-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">Authentification à deux facteurs</h4>
                        <div class="space-y-3">
                            @if(auth()->user()->is_2fa_enabled)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">2FA activée</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="ri-shield-check-line mr-1"></i>
                                        Activée
                                    </span>
                                </div>
                                <button type="button" onclick="openDisable2FAModal()" class="w-full inline-flex justify-center items-center px-3 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="ri-shield-cross-line mr-2"></i>
                                    Désactiver 2FA
                                </button>
                            @else
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">2FA désactivée</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="ri-shield-cross-line mr-1"></i>
                                        Désactivée
                                    </span>
                                </div>
                                <a href="{{ route('2fa.setup') }}" class="w-full inline-flex justify-center items-center px-3 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="ri-shield-check-line mr-2"></i>
                                    Activer 2FA
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeProfileModal()" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Désactiver 2FA -->
<div id="disable2FAModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Désactiver 2FA</h3>
                <button onclick="closeDisable2FAModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="ri-close-line text-xl"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('2fa.disable') }}">
                @csrf
                <div class="space-y-4">
                    <p class="text-sm text-gray-600">
                        Entrez votre code 2FA actuel pour confirmer la désactivation.
                    </p>
                    <div>
                        <label for="disable_code" class="block text-sm font-medium text-gray-700 mb-1">Code 2FA</label>
                        <input type="text" name="code" id="disable_code" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="Code à 6 chiffres" maxlength="6" pattern="[0-9]{6}">
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeDisable2FAModal()"
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Désactiver
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ajouter Application -->
<div id="addAppModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Ajouter une Application</h3>
                <button onclick="closeAddAppModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="ri-close-line text-xl"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('applications.store') }}" id="addAppForm">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Type d'application</label>
                        <select name="type" id="type" required onchange="adjustForm()" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">-- Choisir un type --</option>
                            <option value="server">Serveur</option>
                            <option value="application">Application</option>
                            <option value="website">Site web</option>
                        </select>
                    </div>

                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
                        <input type="text" name="nom" id="nom" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="identifiant" class="block text-sm font-medium text-gray-700">Identifiant</label>
                        <input type="text" name="identifiant" id="identifiant" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="mot_de_passe" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="categorie" class="block text-sm font-medium text-gray-700">Catégorie</label>
                        <select name="categorie" id="categorie" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                             <option value="" disabled selected>-- Sélectionnez une catégorie --</option>
                             <option value="Production">Production</option>
                             <option value="Développement">Développement</option>
                             <option value="Test">Test</option>
                        </select>
                    </div>

                    <div id="dynamicFields">
                        <!-- Champs spécifiques seront injectés ici via JS -->
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeAddAppModal()" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Graphique mots de passe
const ctxPwd = document.getElementById('passwordChart').getContext('2d');
new Chart(ctxPwd, {
    type: 'doughnut',
    data: {
        labels: ['Fort', 'Moyen', 'Faible'],
        datasets: [{
            data: [{{ $passwordStats['fort'] ?? 0 }}, {{ $passwordStats['moyen'] ?? 0 }}, {{ $passwordStats['faible'] ?? 0 }}],
            backgroundColor: ['#0099cc', '#f59e0b', '#ef4444'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true,
                }
            }
        }
    }
});

// Graphique types d'applications
const ctxType = document.getElementById('typeChart').getContext('2d');
new Chart(ctxType, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($typeStats ?? [])) !!},
        datasets: [{
            label: 'Nombre',
            data: {!! json_encode(array_values($typeStats ?? [])) !!},
            backgroundColor: '#003366',
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                precision: 0,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Fonctions pour les modals
function openProfileModal() {
    document.getElementById('profileModal').classList.remove('hidden');
}

function closeProfileModal() {
    document.getElementById('profileModal').classList.add('hidden');
}

function openDisable2FAModal() {
    document.getElementById('disable2FAModal').classList.remove('hidden');
    closeProfileModal();
}

function closeDisable2FAModal() {
    document.getElementById('disable2FAModal').classList.add('hidden');
}

function openAddAppModal() {
    document.getElementById('addAppModal').classList.remove('hidden');
}

function closeAddAppModal() {
    document.getElementById('addAppModal').classList.add('hidden');
}

// Affiche/cache mot de passe
function togglePassword(id, pwd) {
    const span = document.getElementById(`password-${id}`);
    span.textContent = span.textContent === '••••••••' ? pwd : '••••••••';
}

// Affiche/cache mot de passe partagé
function toggleSharedPassword(id, pwd) {
    const span = document.getElementById(`shared-password-${id}`);
    span.textContent = span.textContent === '••••••••' ? pwd : '••••••••';
}

// Copie dans le presse-papiers
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Mot de passe copié dans le presse-papiers', 'success');
    }).catch(() => {
        showNotification('Erreur lors de la copie', 'error');
    });
}

// Afficher une notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-md shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        'bg-otc-light text-white'
    }`;
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Suppression d'application
function deleteApp(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette application ?')) {
        fetch(`/applications/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => {
            if (response.ok) {
                window.location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression');
        });
    }
}

// Dynamique formulaire en fonction du type choisi
function adjustForm() {
    const type = document.getElementById('type').value;
    const container = document.getElementById('dynamicFields');
    container.innerHTML = '';

    if(type === 'server') {
        container.innerHTML = `
            <div>
                <label for="ip" class="block text-sm font-medium text-gray-700">IP</label>
                <input type="text" name="ip" id="ip" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
            <div>
                <label for="port" class="block text-sm font-medium text-gray-700">Port</label>
                <input type="text" name="port" id="port" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
            <div>
                <label for="environnement" class="block text-sm font-medium text-gray-700">Environnement</label>
                <select name="environnement" id="environnement" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    <option value="prod">Production</option>
                    <option value="dev">Développement</option>
                    <option value="test">Test</option>
                </select>
            </div>
        `;
    } else if(type === 'website') {
        container.innerHTML = `
            <div>
                <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
                <input type="url" name="url" id="url" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
            <div>
                <label for="cms" class="block text-sm font-medium text-gray-700">CMS</label>
                <input type="text" name="cms" id="cms" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
            <div>
                <label for="hebergeur" class="block text-sm font-medium text-gray-700">Hébergeur</label>
                <input type="text" name="hebergeur" id="hebergeur" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
        `;
    } else if(type === 'application') {
        container.innerHTML = `
            <div>
                <label for="type_detail" class="block text-sm font-medium text-gray-700">Type détail</label>
                <input type="text" name="type_detail" id="type_detail" placeholder="ex: FTP, SSH" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
        `;
    }
}

// Fermer les modals en cliquant à l'extérieur
window.onclick = function(event) {
    const profileModal = document.getElementById('profileModal');
    const addAppModal = document.getElementById('addAppModal');
    const disable2FAModal = document.getElementById('disable2FAModal');

    if (event.target === profileModal) {
        closeProfileModal();
    }
    if (event.target === addAppModal) {
        closeAddAppModal();
    }
    if (event.target === disable2FAModal) {
        closeDisable2FAModal();
    }
}
</script>

@endsection
