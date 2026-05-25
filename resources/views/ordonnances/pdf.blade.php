<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordonnance - {{ $consultation->patient->user->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background: white;
        }

        .page {
            width: 21cm;
            height: 29.7cm;
            padding: 20mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header {
            border-bottom: 2px solid #003366;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header-left {
            float: left;
            width: 60%;
        }

        .header-right {
            float: right;
            width: 35%;
            text-align: right;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        .clinic-name {
            font-size: 20px;
            font-weight: bold;
            color: #003366;
            margin-bottom: 5px;
        }

        .doctor-info {
            font-size: 12px;
            line-height: 1.8;
            margin-top: 10px;
        }

        .doctor-name {
            font-size: 13px;
            font-weight: bold;
        }

        .patient-info {
            background: #f5f5f5;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 3px solid #003366;
        }

        .patient-info p {
            font-size: 11px;
            margin: 3px 0;
        }

        .rx-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            color: #003366;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background: #e8e8e8;
            padding: 8px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
            border: 1px solid #ccc;
        }

        td {
            padding: 8px;
            font-size: 11px;
            border: 1px solid #ddd;
        }

        .notes {
            background: #fffef0;
            padding: 10px;
            border: 1px solid #e6e6cc;
            margin-bottom: 20px;
            font-size: 11px;
        }

        .signature-area {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .signature-block {
            width: 40%;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 30px;
            padding-top: 5px;
            font-size: 10px;
        }

        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 9px;
            text-align: center;
            color: #666;
        }

        .date-issued {
            text-align: right;
            font-size: 11px;
            margin-bottom: 20px;
        }

        @media print {
            body {
                background: white;
            }
            .page {
                box-shadow: none;
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header clearfix">
            <div class="header-left">
                <div class="clinic-name">Cabinet Médical</div>
                <div class="doctor-info">
                    <div class="doctor-name">Dr. {{ $consultation->medecin->user->name }}</div>
                    <div>Spécialité: {{ $consultation->medecin->specialite }}</div>
                    <div>N° d'Ordre: {{ $consultation->medecin->num_ordre }}</div>
                </div>
            </div>
            <div class="header-right">
                <p><strong>ORDONNANCE</strong></p>
                <p style="margin-top: 10px;">Date: <strong>{{ $consultation->date_consultation->format('d/m/Y') }}</strong></p>
            </div>
        </div>

        <!-- Patient Info -->
        <div class="patient-info">
            <p><strong>Patient:</strong> {{ $consultation->patient->user->name }}</p>
            <p><strong>N° Dossier:</strong> {{ $consultation->patient->num_dossier }}</p>
            <p><strong>Date de naissance:</strong> {{ $consultation->patient->date_naissance->format('d/m/Y') }}</p>
            <p><strong>Âge:</strong> {{ $consultation->patient->date_naissance->age }} ans</p>
        </div>

        <!-- Prescription Title -->
        <div class="rx-title">Médicaments prescrits</div>

        <!-- Medications Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 30%;">Médicament</th>
                    <th style="width: 20%;">Posologie</th>
                    <th style="width: 15%;">Durée</th>
                    <th style="width: 35%;">Instructions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $medicaments = json_decode($consultation->medicaments, true);
                @endphp
                @foreach($medicaments as $med)
                    <tr>
                        <td><strong>{{ $med['nom'] }}</strong></td>
                        <td>{{ $med['dosage'] }}</td>
                        <td>{{ $med['duree'] }}</td>
                        <td>{{ $med['instructions'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- General Instructions -->
        <div class="notes">
            <p><strong>Recommandations générales:</strong></p>
            <ul style="margin-left: 15px; margin-top: 5px;">
                <li>Respecter scrupuleusement la posologie indiquée</li>
                <li>Ne pas interrompre le traitement sans avis médical</li>
                <li>Signaler tout effet secondaire anormal</li>
                <li>Conserver les médicaments à température ambiante, à l'abri de la lumière</li>
            </ul>
        </div>

        @if($consultation->notes)
            <div class="notes">
                <p><strong>Remarques cliniques:</strong></p>
                <p style="margin-top: 5px;">{{ $consultation->notes }}</p>
            </div>
        @endif

        <!-- Signature Area -->
        <div class="signature-area">
            <div class="signature-block">
                <div class="signature-line">
                    Signature du médecin
                </div>
            </div>
            <div class="signature-block">
                <div class="signature-line">
                    Cachet du cabinet
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Validité: Cette ordonnance est valable {{ now()->addDays(7)->format('d/m/Y') }}</p>
            <p style="margin-top: 10px;">Cabinet Médical - Système de Gestion Médicale</p>
        </div>
    </div>
</body>
</html>
