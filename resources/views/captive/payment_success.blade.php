<html>
    <head>
        <title>Paiement réussi</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        @vite(['resources/css/app.css','resources/js/app.js'])
    </head>
    <body class="p-6">
        <h1>Paiement réussi</h1>
        <p>Votre accès Internet est activé.</p>
        <p>Expiration: {{ optional($payment->expiry_time)->format('d/m/Y H:i') }}</p>
    </body>
</html>


