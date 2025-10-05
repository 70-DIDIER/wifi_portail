<html>
    <head>
        <title>Choix des forfaits</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        @vite(['resources/css/app.css','resources/js/app.js'])
    </head>
    <body class="p-6">
        <h1>Choisissez votre forfait</h1>
        @if(session('error'))
            <div class="text-red-600">{{ session('error') }}</div>
        @endif
        @error('package_id')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        <div>
            @foreach($packages as $package)
                <form method="POST" action="{{ route('payment.start') }}" style="margin-bottom:16px;border:1px solid #ddd;padding:12px;">
                    @csrf
                    <div style="font-weight:bold;">{{ $package->name }}</div>
                    <div>{{ $package->duration_hours }} h — {{ number_format($package->price_fcfa, 0, ',', ' ') }} FCFA</div>
                    <input type="hidden" name="package_id" value="{{ $package->id }}" />
                    <input type="hidden" name="mac_address" value="{{ $clientMac }}" />
                    <div style="margin-top:8px;">
                        <label>Méthode de paiement</label>
                        <select name="payment_method">
                            <option value="orange">Orange Money</option>
                            <option value="mtn">MTN MoMo</option>
                            <option value="moov">Moov</option>
                        </select>
                    </div>
                    <div style="margin-top:8px;">
                        <label>Numéro MoMo (MSISDN)</label>
                        <input type="tel" name="payer_msisdn" placeholder="Ex: 24206XXXXXXX" required />
                    </div>
                    <button type="submit" style="margin-top:8px;">Payer</button>
                </form>
            @endforeach
        </div>
        <div style="margin-top:12px;">
            <a href="{{ route('captive.landing') }}">Retour</a>
        </div>
    </body>
</html>


