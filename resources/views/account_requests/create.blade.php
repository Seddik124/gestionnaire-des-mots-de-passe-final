@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-otc-gray py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full space-y-8">
        <div class="bg-otc-white shadow-lg rounded-lg p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-otc-black mb-2">
                    Demande de Compte
                </h2>
                <p class="text-lg text-gray-600">
                    Remplissez le formulaire ci-dessous pour demander un compte
                </p>
            </div>
            
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-lg mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <form class="space-y-6" method="POST" action="{{ route('account-request.store') }}">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-otc-black mb-2">Prénom</label>
                        <input id="first_name" name="first_name" type="text" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                               placeholder="Votre prénom" value="{{ old('first_name') }}">
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-otc-black mb-2">Nom</label>
                        <input id="last_name" name="last_name" type="text" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                               placeholder="Votre nom" value="{{ old('last_name') }}">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-otc-black mb-2">Email</label>
                        <input id="email" name="email" type="email" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                               placeholder="votre.email@exemple.com" value="{{ old('email') }}">
                    </div>
                    <div>
                        <label for="login" class="block text-sm font-medium text-otc-black mb-2">Login</label>
                        <input id="login" name="login" type="text" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                               placeholder="Nom d'utilisateur" value="{{ old('login') }}">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-otc-black mb-2">Notes (optionnel)</label>
                    <textarea id="notes" name="notes" rows="4" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                              placeholder="Informations supplémentaires, raison de la demande...">{{ old('notes') }}</textarea>
                </div>

                @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg" role="alert">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="pt-4">
                    <button type="submit" 
                            class="w-full flex justify-center py-4 px-6 border border-transparent text-lg font-medium rounded-lg text-white bg-otc-dark hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-otc-light transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 