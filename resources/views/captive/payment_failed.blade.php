<html>
    <head>
        <title>Paiement échoué</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        @vite(['resources/css/app.css','resources/js/app.js'])
    </head>
    <body class="p-6">
        <h1>Paiement échoué</h1>
        <p>Le paiement n'a pas abouti. Veuillez réessayer.</p>
        <a href="{{ route('captive.packages') }}">Retour aux forfaits</a>
    </body>
</html>


