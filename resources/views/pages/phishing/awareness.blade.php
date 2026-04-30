<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alerte sécurité — ShieldX</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-full bg-gray-50 flex items-center justify-center p-6">

    <div class="w-full max-w-lg">
        <!-- Warning card -->
        <div class="rounded-2xl border border-error-200 bg-white shadow-lg overflow-hidden">
            <!-- Red top bar -->
            <div class="h-2 bg-error-500"></div>

            <div class="p-8 text-center">
                <!-- Shield icon -->
                <div class="flex items-center justify-center w-20 h-20 mx-auto rounded-full bg-error-50 mb-6">
                    <svg width="40" height="40" fill="none" viewBox="0 0 24 24">
                        <path d="M12 2L4 5v6c0 5.5 3.8 10.7 8 12 4.2-1.3 8-6.5 8-12V5l-8-3z" stroke="#f04438" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M12 8v4M12 16h.01" stroke="#f04438" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-gray-900 mb-2">Vous avez cliqué sur un lien de phishing</h1>
                <p class="text-gray-500 text-sm mb-6">
                    Cet email faisait partie d'une <strong class="text-gray-700">simulation de phishing</strong> organisée par votre entreprise.
                    Il ne s'agissait pas d'un vrai danger, mais dans une situation réelle, cela aurait pu compromettre vos données.
                </p>

                <div class="rounded-xl border border-warning-200 bg-warning-50 p-4 text-left mb-6">
                    <p class="text-sm font-semibold text-warning-700 mb-2">⚠️ Comment reconnaître un email de phishing ?</p>
                    <ul class="text-sm text-warning-700 space-y-1 list-disc list-inside">
                        <li>Vérifiez l'adresse email de l'expéditeur</li>
                        <li>Méfiez-vous des demandes urgentes</li>
                        <li>Survolez les liens avant de cliquer</li>
                        <li>Ne saisissez jamais vos identifiants sans vérification</li>
                        <li>En cas de doute, contactez le service IT</li>
                    </ul>
                </div>

                @if ($module)
                <div class="rounded-xl border border-brand-200 bg-brand-50 p-4 text-left mb-6">
                    <p class="text-sm font-semibold text-brand-700 mb-1">📚 Formation recommandée</p>
                    <p class="text-sm text-brand-600">Le module <strong>{{ $module->title }}</strong> vous a été assigné pour approfondir vos connaissances sur ce sujet.</p>
                    @auth
                    <a href="{{ route('employee.modules.show', $module) }}" class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700">
                        Accéder au module →
                    </a>
                    @endauth
                </div>
                @endif

                <div class="flex gap-3 justify-center">
                    <button
                        onclick="reportPhishing(this)"
                        data-token="{{ $result->tracking_token }}"
                        {{ $result->reported_at ? 'disabled' : '' }}
                        class="rounded-lg {{ $result->reported_at ? 'border border-success-200 bg-success-50 text-success-600 cursor-default' : 'bg-error-500 text-white hover:bg-error-600' }} px-5 py-2.5 text-sm font-medium transition">
                        {{ $result->reported_at ? '✓ Déjà signalé' : '🚨 Je signale cet email' }}
                    </button>
                    @auth
                    <a href="{{ route('employee.dashboard') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Mon tableau de bord
                    </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Branding -->
        <div class="mt-6 text-center">
            <div class="inline-flex items-center gap-2">
                <svg width="24" height="24" viewBox="0 0 64 64" fill="none">
                    <path d="M32 4L8 14v18c0 16.5 11.4 31.9 24 36 12.6-4.1 24-19.5 24-36V14L32 4z" stroke="#3ea574" stroke-width="4" stroke-linejoin="round"/>
                    <path d="M22 32l7 7 13-13" stroke="#3ea574" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="text-sm font-semibold text-gray-700">Shield<span style="color:#3ea574">X</span></span>
            </div>
            <p class="text-xs text-gray-400 mt-1">Plateforme de sensibilisation à la cybersécurité</p>
        </div>
    </div>

    <script>
    function reportPhishing(btn) {
        const token = btn.dataset.token;
        fetch('/phishing/track/report/' + token, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
            .then(() => {
                btn.disabled = true;
                btn.textContent = '✓ Signalement enregistré';
                btn.className = btn.className.replace('bg-error-500 text-white hover:bg-error-600', 'border border-success-200 bg-success-50 text-success-600 cursor-default');
            });
    }
    </script>
</body>
</html>
