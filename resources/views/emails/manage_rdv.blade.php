<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gérer votre rendez-vous</title>
</head>
<body style="font-family:Arial,Helvetica,sans-serif;color:#111;">
    <div style="max-width:600px;margin:0 auto;padding:20px;">
        <h2 style="color:#0b5bd7;">Votre rendez-vous à la Clinique JIJI</h2>
        <p>Bonjour,</p>
        <p>Votre rendez-vous a bien été enregistré :</p>
        <ul>
            <li><strong>Date :</strong> {{ $rdv->date->format('d/m/Y') }}</li>
            <li><strong>Heure :</strong> {{ $rdv->heure instanceof \Carbon\Carbon ? $rdv->heure->format('H:i') : $rdv->heure }}</li>
            <li><strong>Motif :</strong> {{ $rdv->motif }}</li>
        </ul>
        <p>Pour modifier ou annuler ce rendez-vous, utilisez le lien sécurisé ci‑dessous :</p>
        <p><a href="{{ $manageLink }}">Gérer mon rendez-vous</a></p>
        <p>Si vous n'avez pas demandé ce rendez-vous, ignorez simplement ce message.</p>
        <p>Cordialement,<br>Clinique JIJI</p>
    </div>
</body>
</html>
