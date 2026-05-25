<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('consultations')->truncate();
        DB::table('rendez_vous')->truncate();
        DB::table('antecedents')->truncate();
        DB::table('patients')->truncate();
        DB::table('medecins')->truncate();
        DB::table('users')->truncate();
        Schema::enableForeignKeyConstraints();

        $demo = config('demo_accounts');

        $admin = User::create([
            'name' => 'Admin Sante',
            'email' => $demo['admin']['email'],
            'password' => $demo['admin']['password'],
            'role' => 'admin',
        ]);

        $medecinsData = [
            [
                'name' => 'Dr Hassan El Amrani',
                'email' => 'dr.hassan@medical.ma',
                'specialite' => 'Cardiologie',
                'num_ordre' => 'ORD-CARD-1001',
            ],
            [
                'name' => 'Dr Fatima Benjelloun',
                'email' => 'dr.fatima@medical.ma',
                'specialite' => 'Pediatrie',
                'num_ordre' => 'ORD-PED-1002',
            ],
            [
                'name' => 'Dr Karim Alaoui',
                'email' => 'dr.karim@medical.ma',
                'specialite' => 'Generaliste',
                'num_ordre' => 'ORD-GEN-1003',
            ],
        ];

        $medecinIds = [];
        foreach ($medecinsData as $medecinData) {
            $medecinUser = User::create([
                'name' => $medecinData['name'],
                'email' => $medecinData['email'],
                'password' => $demo['medecin']['password'],
                'role' => 'medecin',
            ]);

            $medecinId = DB::table('medecins')->insertGetId([
                'user_id' => $medecinUser->id,
                'specialite' => $medecinData['specialite'],
                'num_ordre' => $medecinData['num_ordre'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $medecinIds[] = $medecinId;
        }

        $patientsData = [
            ['nom' => 'Ait Ben', 'prenom' => 'Youssef', 'email' => 'youssef.aitben@medical.ma', 'telephone' => '0612345678', 'adresse' => 'Quartier Maarif, Casablanca', 'date_naissance' => '1992-03-14', 'sexe' => 'M'],
            ['nom' => 'El Idrissi', 'prenom' => 'Salma', 'email' => 'salma.elidrissi@medical.ma', 'telephone' => '0623456789', 'adresse' => 'Hay Riad, Rabat', 'date_naissance' => '1988-11-02', 'sexe' => 'F'],
            ['nom' => 'Bennani', 'prenom' => 'Omar', 'email' => 'omar.bennani@medical.ma', 'telephone' => '0634567890', 'adresse' => 'Gueliz, Marrakech', 'date_naissance' => '1979-07-22', 'sexe' => 'M'],
            ['nom' => 'Tazi', 'prenom' => 'Nadia', 'email' => 'nadia.tazi@medical.ma', 'telephone' => '0645678901', 'adresse' => 'Agdal, Fes', 'date_naissance' => '1995-01-18', 'sexe' => 'F'],
            ['nom' => 'Lahlou', 'prenom' => 'Mehdi', 'email' => 'mehdi.lahlou@medical.ma', 'telephone' => '0656789012', 'adresse' => 'Ibn Battouta, Tanger', 'date_naissance' => '1985-09-30', 'sexe' => 'M'],
            ['nom' => 'Amrani', 'prenom' => 'Khadija', 'email' => 'khadija.amrani@medical.ma', 'telephone' => '0667890123', 'adresse' => 'Sidi Maafa, Oujda', 'date_naissance' => '1990-05-08', 'sexe' => 'F'],
            ['nom' => 'Zerouali', 'prenom' => 'Hamza', 'email' => 'hamza.zerouali@medical.ma', 'telephone' => '0678901234', 'adresse' => 'Anfa, Casablanca', 'date_naissance' => '2000-12-10', 'sexe' => 'M'],
            ['nom' => 'Slaoui', 'prenom' => 'Imane', 'email' => 'imane.slaoui@medical.ma', 'telephone' => '0689012345', 'adresse' => 'Talborjt, Agadir', 'date_naissance' => '1997-06-25', 'sexe' => 'F'],
            ['nom' => 'Boussaid', 'prenom' => 'Rachid', 'email' => 'rachid.boussaid@medical.ma', 'telephone' => '0690123456', 'adresse' => 'Mhamid, Marrakech', 'date_naissance' => '1982-04-12', 'sexe' => 'M'],
            ['nom' => 'Cherkaoui', 'prenom' => 'Amina', 'email' => 'amina.cherkaoui@medical.ma', 'telephone' => '0601234567', 'adresse' => 'Souissi, Rabat', 'date_naissance' => '1993-08-19', 'sexe' => 'F'],
        ];

        $patientIds = [];
        foreach ($patientsData as $patientData) {
            $patientUser = User::create([
                'name' => $patientData['prenom'].' '.$patientData['nom'],
                'email' => $patientData['email'],
                'password' => $demo['patient']['password'],
                'role' => 'patient',
            ]);

            $patientId = DB::table('patients')->insertGetId([
                'user_id' => $patientUser->id,
                'telephone' => $patientData['telephone'],
                'adresse' => $patientData['adresse'],
                'date_naissance' => $patientData['date_naissance'],
                'sexe' => $patientData['sexe'],
                'num_dossier' => 'TMP',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('patients')
                ->where('id', $patientId)
                ->update(['num_dossier' => 'DOS-2024-'.str_pad((string) $patientId, 4, '0', STR_PAD_LEFT)]);

            $patientIds[] = $patientId;
        }

        $statuts = ['planifie', 'confirme', 'annule', 'termine'];
        $motifs = [
            'Controle annuel',
            'Douleurs thoraciques',
            'Suivi diabete',
            'Consultation pediatrique',
            'Bilan tension arterielle',
            'Maux de tete persistants',
            'Suivi grossesse',
            'Douleur abdominale',
        ];

        for ($i = 0; $i < 15; $i++) {
            DB::table('rendez_vous')->insert([
                'patient_id' => $patientIds[array_rand($patientIds)],
                'medecin_id' => $medecinIds[array_rand($medecinIds)],
                'date' => now()->addDays(rand(-30, 30))->toDateString(),
                'heure' => sprintf('%02d:%02d:00', rand(8, 18), [0, 15, 30, 45][array_rand([0, 15, 30, 45])]),
                'statut' => $statuts[$i % count($statuts)],
                'motif' => $motifs[array_rand($motifs)],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $diagnostics = [
            'Hypertension arterielle legere',
            'Infection respiratoire virale',
            'Gastro-enterite aigue',
            'Anemie ferriprive',
            'Migraine chronique',
            'Bronchite aigue',
            'Dermatite allergique',
            'Syndrome grippal',
            'Conjonctivite',
            'Lombalgie commune',
        ];

        $ordonnances = [
            'Paracetamol 1g, 3 fois par jour pendant 5 jours.',
            'Amoxicilline 1g, 2 fois par jour pendant 7 jours.',
            'Ibuprofene 400mg apres les repas pendant 3 jours.',
            'Fer oral 80mg par jour pendant 3 mois.',
            'Sirop antitussif 10ml matin et soir pendant 5 jours.',
            'Omeprazole 20mg le matin pendant 14 jours.',
            'Vitamine D 1 ampoule par mois pendant 3 mois.',
            'Solution saline nasale, 4 fois par jour.',
        ];

        for ($i = 0; $i < 20; $i++) {
            DB::table('consultations')->insert([
                'patient_id' => $patientIds[array_rand($patientIds)],
                'medecin_id' => $medecinIds[array_rand($medecinIds)],
                'date_consultation' => now()->addDays(rand(-90, 0))->toDateString(),
                'medicaments' => 'Traitement adapte au diagnostic',
                'diagnostic' => $diagnostics[array_rand($diagnostics)],
                'notes' => 'Patient stable, suivi recommande dans 2 semaines.',
                'ordonnance' => $ordonnances[array_rand($ordonnances)],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
