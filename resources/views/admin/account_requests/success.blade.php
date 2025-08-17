@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <i class="ri-check-line text-6xl text-green-500 mx-auto mb-4"></i>
            <h2 class="text-3xl font-extrabold text-gray-900 mb-4">
                Compte Créé avec Succès !
            </h2>
            <p class="text-gray-600 mb-8">
                Le compte pour <strong>{{ $user->first_name }} {{ $user->last_name }}</strong> a été créé avec succès.
            </p>

            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Informations de connexion :</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p><strong>Login :</strong> {{ $user->login }}</p>
                    <p><strong>Email :</strong> {{ $user->email }}</p>
                    <p><strong>Mot de passe temporaire :</strong> password123</p>
                </div>
            </div>

            <!-- Section 2FA -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-medium text-blue-900 mb-3 flex items-center">
                    <i class="ri-shield-check-line mr-2"></i>
                    Authentification 2FA
                </h3>
                <p class="text-sm text-blue-800 mb-4">
                    La 2FA a été automatiquement activée. Scannez le QR code avec Google Authenticator :
                </p>

                <div class="flex justify-center mb-4">
                   <div class="bg-white p-4 rounded-lg border-2 border-blue-200 shadow-sm">
                      <div class="p-1 bg-white">
                          {!! $qrCodeSvg !!}
                      </div>
                      <p class="mt-2 text-xs text-gray-500">Scannez ce code avec votre appli 2FA</p>
                   </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-blue-900 mb-2">Clé secrète (si vous ne pouvez pas scanner le QR code) :</label>
                    <div class="flex items-center space-x-2">
                        <input type="text" value="{{ $secret }}" readonly class="flex-1 px-3 py-2 border border-blue-300 rounded-md shadow-sm bg-blue-50 text-blue-900 text-sm font-mono">
                        <button type="button" onclick="copyToClipboard('{{ $secret }}')" class="px-3 py-2 border border-blue-300 rounded-md shadow-sm text-sm font-medium text-blue-700 bg-white hover:bg-blue-50">
                            <i class="ri-clipboard-line"></i>
                        </button>
                    </div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-sm text-yellow-800">
                        <strong>Important :</strong> L'utilisateur devra utiliser ce code 2FA lors de sa première connexion.
                    </p>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-yellow-800">
                    <strong>Note :</strong> L'utilisateur devra changer son mot de passe lors de sa première connexion.
                </p>
            </div>

            <a href="{{ route('admin.account_requests.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
    <i class="ri-arrow-left-line mr-2"></i>
    Retour aux demandes
</a>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Afficher une notification
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 px-6 py-3 rounded-md shadow-lg z-50 bg-green-500 text-white';
        notification.textContent = 'Clé secrète copiée !';
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }).catch(() => {
        alert('Erreur lors de la copie');
    });
}
</script>
@endsection
