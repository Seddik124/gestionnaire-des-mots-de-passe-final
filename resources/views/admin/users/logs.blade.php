@extends('layouts.app')

@section('content')
<!-- Navigation -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <i class="ri-admin-line text-2xl text-red-600 mr-3"></i>
                <h1 class="text-xl font-semibold text-gray-900">Logs d'Activité</h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="ri-arrow-left-line mr-2"></i>
                    Retour aux Utilisateurs
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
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
    
    <!-- Informations de l'utilisateur -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 h-12 w-12">
                <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center">
                    <span class="text-lg font-medium text-gray-700">
                        {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
                    </span>
                </div>
            </div>
            <div class="ml-4">
                <h2 class="text-xl font-semibold text-gray-900">{{ $user->first_name }} {{ $user->last_name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }} • {{ $user->login }}</p>
                <div class="flex items-center mt-2 space-x-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $user->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->is_2fa_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $user->is_2fa_enabled ? '2FA Activée' : '2FA Désactivée' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques des logs -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="ri-file-list-line text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Logs</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $logs->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="ri-login-box-line text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Connexions</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $logs->where('action', 'login')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="ri-apps-line text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Actions Apps</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $logs->whereIn('action', ['application_created', 'application_updated', 'application_deleted'])->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="ri-share-line text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Partages</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $logs->where('action', 'password_shared')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs d'activité -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 flex items-center">
                <i class="ri-file-list-line text-green-600 mr-2"></i>
                Historique des Activités
            </h3>
        </div>
        <div class="overflow-y-auto max-h-96">
            @forelse ($logs as $log)
            <div class="px-6 py-4 border-b border-gray-100 last:border-b-0 hover:bg-gray-50">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-900">{{ $log->action }}</span>
                            <span class="ml-2 text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        @if($log->description)
                        <p class="text-sm text-gray-600 mt-1">{{ $log->description }}</p>
                        @endif
                        <div class="flex items-center mt-2 space-x-4">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="ri-map-pin-line mr-1"></i>
                                {{ $log->ip_address }}
                            </span>
                            @if($log->user_agent)
                            <span class="text-xs text-gray-500 truncate max-w-xs">
                                {{ $log->user_agent }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="ml-4 text-right">
                        <span class="text-xs text-gray-500">{{ $log->created_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center">
                <i class="ri-file-list-line text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">Aucun log d'activité trouvé pour cet utilisateur.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($logs->hasPages())
        <div class="px-6 py-3 border-t border-gray-200">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>

@endsection 