<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionnaire de Mots de Passe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .container {
            position: relative;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 14px 28px rgba(0,0,0,0.25), 0 10px 10px rgba(0,0,0,0.22);
            position: relative;
            overflow: hidden;
            width: 900px;
            max-width: 100%;
            min-height: 600px;
        }
        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }
        .sign-in-container {
            left: 0;
            width: 50%;
            z-index: 2;
        }
        .sign-up-container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
            pointer-events: none;
        }
        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }
        .overlay {
            background: linear-gradient(135deg, #003366 0%, #0099cc 100%);
            color: white;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }
        .overlay-panel {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 40px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }
        .overlay-left {
            transform: translateX(-20%);
        }
        .overlay-right {
            right: 0;
            transform: translateX(0);
        }
        .container.right-panel-active .sign-in-container {
            transform: translateX(100%);
        }
        .container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            pointer-events: auto;
        }
        .container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }
        .container.right-panel-active .overlay {
            transform: translateX(50%);
        }
        .container.right-panel-active .overlay-left {
            transform: translateX(0);
        }
        .container.right-panel-active .overlay-right {
            transform: translateX(20%);
        }
        
        /* Amélioration de la visibilité des boutons */
        .form-container button[type="submit"] {
            opacity: 1 !important;
            visibility: visible !important;
            display: block !important;
            position: relative !important;
            z-index: 10 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
        }
        
        /* Amélioration de la visibilité des commentaires et messages */
        .form-container .alert {
            opacity: 1 !important;
            visibility: visible !important;
            position: relative !important;
            z-index: 10 !important;
            margin-bottom: 1rem !important;
        }
        
        /* Debug: rendre le formulaire d'enregistrement plus visible */
        .sign-up-container {
            background: white;
        }
        
        .sign-up-container form {
            opacity: 1;
            visibility: visible;
        }
        
        /* Amélioration des labels et inputs */
        .form-container label {
            font-weight: 600 !important;
            color: #374151 !important;
            margin-bottom: 0.5rem !important;
        }
        
        .form-container input,
        .form-container textarea {
            border: 2px solid #d1d5db !important;
            border-radius: 8px !important;
            padding: 12px 16px !important;
            font-size: 16px !important;
            transition: all 0.2s ease !important;
        }
        
        .form-container input:focus,
        .form-container textarea:focus {
            border-color: #0099cc !important;
            box-shadow: 0 0 0 3px rgba(0, 153, 204, 0.1) !important;
        }
        
        /* Amélioration des boutons */
        .form-container button[type="submit"] {
            background: linear-gradient(135deg, #003366 0%, #0099cc 100%) !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 14px 24px !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            color: white !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
        }
        
        .form-container button[type="submit"]:hover {
            background: linear-gradient(135deg, #002244 0%, #0088b3 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15) !important;
        }
        
        /* Amélioration des messages d'erreur et de succès */
        .alert {
            border-radius: 8px !important;
            padding: 12px 16px !important;
            margin-bottom: 16px !important;
            font-weight: 500 !important;
        }
        
        .alert ul {
            margin: 0 !important;
            padding-left: 20px !important;
        }
        
        .alert li {
            margin-bottom: 4px !important;
        }
    </style>
</head>
<body class="bg-otc-gray min-h-screen flex items-center justify-center p-4">
    <div class="container" id="container">
        <!-- Formulaire de Connexion -->
        <div class="form-container sign-in-container">
            <form method="POST" action="{{ route('login.custom') }}" class="bg-white flex items-center justify-center flex-col px-12 py-12 h-full">
                @csrf
                <h1 class="text-3xl font-bold text-otc-black mb-8">Se Connecter</h1>
                
                @if($errors->any())
                    <div class="alert bg-red-50 border border-red-200 text-red-700 w-full">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-6 w-full">
                    <div>
                        <label for="login_username" class="block text-sm font-medium text-otc-black mb-2">Nom d'utilisateur</label>
                        <input type="text" name="login" id="login_username" value="{{ old('login') }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-otc-black mb-2">Mot de passe</label>
                        <input type="password" name="password" id="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light">
                    </div>

                    <div>
                        <label for="code_2fa" class="block text-sm font-medium text-otc-black mb-2">Code 2FA (si activé)</label>
                        <input type="text" name="code_2fa" id="code_2fa" placeholder="Code à 6 chiffres" maxlength="6" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light">
                        <p class="mt-1 text-sm text-gray-500">Code 2FA requis si activé sur votre compte</p>
                    </div>

                    <button type="submit" 
                            class="w-full bg-otc-dark text-white py-3 px-6 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-otc-light focus:ring-offset-2 transition duration-200 text-lg font-medium">
                        <i class="ri-login-box-line mr-2"></i>
                        Se Connecter
                    </button>
                </div>
            </form>
        </div>

        
        <div class="form-container sign-up-container">
            <form method="POST" action="{{ route('account-request.store') }}" class="bg-white flex items-center justify-center flex-col px-12 py-12 h-full">
                @csrf
                <h1 class="text-3xl font-bold text-otc-black mb-8">Créer un Compte</h1>
                
                @if($errors->any())
                    <div class="alert bg-red-50 border border-red-200 text-red-700 w-full">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert bg-green-50 border border-green-200 text-green-700 w-full">
                        <i class="ri-check-line mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="space-y-6 w-full">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-otc-black mb-2">Prénom</label>
                            <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light">
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-otc-black mb-2">Nom</label>
                            <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-otc-black mb-2">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light">
                        </div>

                        <div>
                            <label for="login" class="block text-sm font-medium text-otc-black mb-2">Login</label>
                            <input type="text" name="login" id="login" value="{{ old('login') }}" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light">
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-otc-black mb-2">Notes (optionnel)</label>
                        <textarea name="notes" id="notes" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-otc-light focus:border-otc-light"
                                  placeholder="Informations supplémentaires, raison de la demande...">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-otc-dark text-white py-3 px-6 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-otc-light focus:ring-offset-2 transition duration-200 text-lg font-medium">
                        <i class="ri-user-add-line mr-2"></i>
                        Enregistrer la Demande
                    </button>
                </div>
            </form>
        </div>

        
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1 class="text-3xl font-bold mb-6">Bon retour !</h1>
                    <p class="text-lg mb-8">Pour rester connecté avec nous, veuillez vous connecter avec vos informations personnelles</p>
                    <button class="ghost bg-transparent border-2 border-white text-white py-4 px-10 rounded-md hover:bg-white hover:text-otc-dark transition duration-200 text-lg font-medium" id="signIn">
                        <i class="ri-login-box-line mr-2"></i>
                        SE CONNECTER
                    </button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1 class="text-3xl font-bold mb-6">Bonjour !</h1>
                    <p class="text-lg mb-8">Si vous n'avez pas de compte, voici où vous pouvez vous enregistrer</p>
                    <button class="ghost bg-transparent border-2 border-white text-white py-4 px-10 rounded-md hover:bg-white hover:text-otc-dark transition duration-200 text-lg font-medium" id="signUp">
                        <i class="ri-user-add-line mr-2"></i>
                        S'ENREGISTRER
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');

        signUpButton.addEventListener('click', () => {
            container.classList.add('right-panel-active');
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove('right-panel-active');
        });
    </script>
</body>
</html>
