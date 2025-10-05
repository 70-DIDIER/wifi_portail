<html>
    <head>
        <title>Admin - Tableau de bord</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        @vite(['resources/css/app.css','resources/js/app.js'])
    </head>
    <body class="p-6">
        <h1>Tableau de bord</h1>
        <ul>
            <li>Forfaits: {{ $stats['packages'] }}</li>
            <li>Paiements: {{ $stats['payments'] }}</li>
            <li>Sessions actives: {{ $stats['active_sessions'] }}</li>
        </ul>
        <a href="{{ route('captive.landing') }}">Voir le portail</a>
    </body>
</html>


