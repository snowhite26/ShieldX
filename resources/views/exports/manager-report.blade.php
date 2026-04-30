<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport équipe</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 24px; }
        h1 { font-size: 18px; color: #3ea574; margin: 0 0 4px; }
        .meta { font-size: 10px; color: #6b7280; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        thead tr { background: #3ea574; color: #fff; }
        th { padding: 8px 10px; text-align: left; font-weight: 600; font-size: 10px; text-transform: uppercase; letter-spacing: .05em; }
        td { padding: 7px 10px; border-bottom: 1px solid #f3f4f6; }
        tr:nth-child(even) td { background: #f9fafb; }
        .good { color: #16a34a; font-weight: 600; }
        .warn { color: #d97706; font-weight: 600; }
        .bad  { color: #dc2626; font-weight: 600; }
        .footer { margin-top: 24px; font-size: 9px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 8px; }
        .teams { font-size: 10px; color: #6b7280; margin-bottom: 16px; }
    </style>
</head>
<body>
    <h1>Rapport de formation — Équipe</h1>
    <p class="meta">Généré le {{ $generated }} · Manager : {{ $manager->name }}</p>
    <p class="teams">Équipes couvertes :
        @foreach ($teams as $t) {{ $t->name }}{{ !$loop->last ? ', ' : '' }} @endforeach
    </p>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Équipe</th>
                <th>Complétion (%)</th>
                <th>Score quiz moyen (%)</th>
                <th>Quiz échoués</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $row)
            <tr>
                <td>{{ $row['name'] }}</td>
                <td>{{ $row['email'] }}</td>
                <td>{{ $row['team'] }}</td>
                <td class="{{ $row['completion'] >= 70 ? 'good' : ($row['completion'] >= 40 ? 'warn' : 'bad') }}">{{ $row['completion'] }}%</td>
                <td class="{{ $row['quiz_score'] >= 70 ? 'good' : ($row['quiz_score'] >= 40 ? 'warn' : 'bad') }}">{{ $row['quiz_score'] }}%</td>
                <td>{{ $row['quiz_failed'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="footer">ShieldX — Plateforme de sensibilisation à la cybersécurité · Rapport confidentiel</p>
</body>
</html>
