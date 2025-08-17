@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Authentification 2FA
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Entrez le code de votre application d'authentification
            </p>
        </div>
        
        <form class="mt-8 space-y-6" method="POST" action="{{ route('2fa.verify') }}">
            @csrf
            <div>
                <label for="code" class="sr-only">Code 2FA</label>
                <input id="code" name="code" type="text" required class="appearance-none rounded relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm" placeholder="Code à 6 chiffres" maxlength="6" pattern="[0-9]{6}">
            </div>

            @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    Vérifier
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 