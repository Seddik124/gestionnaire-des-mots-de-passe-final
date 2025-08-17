<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestionnaire de Mots de Passe')</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f8ff',
                            100: '#e0f2ff',
                            200: '#b3e0ff',
                            300: '#80ccff',
                            400: '#4db3ff',
                            500: '#0099cc',
                            600: '#0088b3',
                            700: '#007799',
                            800: '#006680',
                            900: '#003366',
                        },
                        otc: {
                            dark: '#003366',
                            light: '#0099cc',
                            white: '#ffffff',
                            gray: '#f2f2f2',
                            black: '#000000'
                        }
                    }
                }
            }
        }

        <script>
// Bloquer le clic droit
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
    alert('Inspection du code désactivée');
});

// Bloquer les raccourcis clavier (F12, Ctrl+Shift+I, etc.)
document.addEventListener('keydown', function(e) {
    if (e.key === 'F12' ||
        (e.ctrlKey && e.shiftKey && e.key === 'I') ||
        (e.ctrlKey && e.shiftKey && e.key === 'J') ||
        (e.ctrlKey && e.key === 'U')) {
        e.preventDefault();
        alert('Inspection du code désactivée');
    }
});

// Protection supplémentaire contre la désactivation via console
setInterval(function() {
    debugger;
}, 1000);
</script>




    </script>
</head>
<body class="bg-otc-gray min-h-screen">
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/clipboard@2.0.11/dist/clipboard.min.js"></script>
</body>
</html>
