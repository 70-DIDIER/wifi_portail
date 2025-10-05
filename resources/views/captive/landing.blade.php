<html>
    <head>
        <title>Portail Captif</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        @vite(['resources/css/app.css','resources/js/app.js'])
    </head>
    <body class="p-6">
        <h1>Bienvenue sur le portail WiFi</h1>
        <p>Choisissez un forfait pour accéder à Internet.</p>
        <a href="{{ route('captive.packages') }}">Voir les forfaits</a>
    </body>
</html>


