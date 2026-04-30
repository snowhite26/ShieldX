<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modules en retard — ShieldX</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9fafb; margin: 0; padding: 24px; }
        .card { background: #fff; border-radius: 16px; max-width: 560px; margin: 0 auto; overflow: hidden; border: 1px solid #e5e7eb; }
        .header { background: #3ea574; padding: 24px 32px; }
        .header h1 { color: #fff; margin: 0; font-size: 18px; }
        .header p { color: rgba(255,255,255,0.85); margin: 4px 0 0; font-size: 13px; }
        .body { padding: 28px 32px; }
        .greeting { font-size: 15px; color: #374151; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 13px; }
        th { background: #f3f4f6; text-align: left; padding: 8px 12px; color: #6b7280; font-weight: 600; }
        td { padding: 8px 12px; border-bottom: 1px solid #f3f4f6; color: #374151; }
        .badge { display: inline-block; background: #fef3c7; color: #d97706; padding: 2px 8px; border-radius: 99px; font-size: 11px; font-weight: 600; }
        .footer { padding: 16px 32px; border-top: 1px solid #f3f4f6; font-size: 12px; color: #9ca3af; }
        .btn { display: inline-block; background: #3ea574; color: #fff; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h1>⚠️ Modules en retard</h1>
            <p>ShieldX — Plateforme de sensibilisation cybersécurité</p>
        </div>
        <div class="body">
            <p class="greeting">Bonjour <strong>{{ $employeeName }}</strong>,</p>
            <p style="font-size:14px;color:#374151">Les modules de formation suivants sont en retard et nécessitent votre attention :</p>

            <table>
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Échéance</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($overdueModules as $m)
                    <tr>
                        <td>{{ $m['title'] }}</td>
                        <td><span class="badge">{{ \Carbon\Carbon::parse($m['deadline'])->format('d/m/Y') }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <p style="font-size:13px;color:#6b7280">Connectez-vous à la plateforme ShieldX dès que possible pour compléter ces modules.</p>
            <a href="{{ config('app.url') }}/employee/modules" class="btn">Accéder à mes modules</a>
        </div>
        <div class="footer">Cet email a été envoyé automatiquement par ShieldX. Ne répondez pas à ce message.</div>
    </div>
</body>
</html>
