@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-otc-gray py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-8">
        <div class="bg-otc-white shadow-lg rounded-lg p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-otc-black mb-2">
                    Connexion
                </h2>
                <p class="text-lg text-gray-600">
                    Connectez-vous à votre compte
                </p>
            </div>
            
            <form class="space-y-6" method="POST" action="{{ route('login.custom') }}">
                @csrf
                
                <div class="space-y-4">
                    <div>
                        <label for="login" class="block text-sm font-medium text-otc-black mb-2">Login</label>
                        <input id="login" name="login" type="text" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                               placeholder="Votre nom d'utilisateur" value="{{ old('login') }}">
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-otc-black mb-2">Mot de passe</label>
                        <input id="password" name="password" type="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                               placeholder="Votre mot de passe">
                    </div>
                    
                    <div>
                        <label for="code_2fa" class="block text-sm font-medium text-otc-black mb-2">Code 2FA (optionnel)</label>
                        <input id="code_2fa" name="code_2fa" type="text" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light text-base" 
                               placeholder="Code à 6 chiffres" maxlength="6" pattern="[0-9]{6}">
                        <p class="mt-1 text-sm text-gray-500">Code 2FA requis si activé sur votre compte</p>
                    </div>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Se connecter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 