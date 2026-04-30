<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Team;
use App\Models\Module;
use App\Models\Resource;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Progress;
use App\Models\Notification;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── 1. Create Users ─────────────────────────────────

        $admin = User::create([
            'name' => 'Admin ShieldX',
            'email' => 'admin@shieldx.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $manager = User::create([
            'name' => 'Karim Tahiry',
            'email' => 'manager@shieldx.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);

        $employee1 = User::create([
            'name' => 'Zakariae Asry',
            'email' => 'zakariae@shieldx.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);

        $employee2 = User::create([
            'name' => 'Salma Nejjam',
            'email' => 'salma@shieldx.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);

        $employee3 = User::create([
            'name' => 'Ahmed Bennani',
            'email' => 'ahmed@shieldx.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
        ]);

        // ── 2. Create Team ──────────────────────────────────

        $team = Team::create([
            'name' => 'Équipe Développement',
            'description' => 'Équipe de développement logiciel',
            'manager_id' => $manager->id,
        ]);

        // Assign employees to team
        $manager->update(['team_id' => $team->id]);
        $employee1->update(['team_id' => $team->id]);
        $employee2->update(['team_id' => $team->id]);
        $employee3->update(['team_id' => $team->id]);

        // ── 3. Create Modules ───────────────────────────────

        $module1 = Module::create([
            'title' => 'Introduction à la Cybersécurité',
            'description' => 'Ce module couvre les concepts fondamentaux de la cybersécurité : menaces courantes, bonnes pratiques, et principes de base pour protéger les données de l\'entreprise.',
            'type' => 'obligatoire',
            'deadline' => now()->addDays(30),
            'is_active' => true,
            'created_by' => $admin->id,
            'order' => 1,
        ]);

        $module2 = Module::create([
            'title' => 'Reconnaître le Phishing',
            'description' => 'Apprenez à identifier les tentatives de phishing par email, SMS et téléphone. Ce module présente des exemples concrets et des techniques pour ne pas tomber dans le piège.',
            'type' => 'obligatoire',
            'deadline' => now()->addDays(45),
            'is_active' => true,
            'created_by' => $admin->id,
            'order' => 2,
        ]);

        $module3 = Module::create([
            'title' => 'Sécurité des Mots de Passe',
            'description' => 'Découvrez comment créer des mots de passe robustes, utiliser un gestionnaire de mots de passe, et activer l\'authentification à deux facteurs.',
            'type' => 'optionnel',
            'is_active' => true,
            'created_by' => $admin->id,
            'order' => 3,
        ]);

        // ── 4. Assign Modules to Users ──────────────────────

        $employees = [$employee1, $employee2, $employee3];

        foreach ($employees as $emp) {
            $emp->modules()->attach($module1->id, ['assigned_at' => now()]);
            $emp->modules()->attach($module2->id, ['assigned_at' => now()]);
        }

        // ── 5. Create Resources ─────────────────────────────

        Resource::create([
            'module_id' => $module1->id,
            'type' => 'video',
            'title' => 'Les bases de la cybersécurité - Introduction',
            'file_path' => 'resources/modules/1/intro-cybersecurite.mp4',
            'duration' => 600,
            'order' => 1,
        ]);

        Resource::create([
            'module_id' => $module1->id,
            'type' => 'pdf',
            'title' => 'Guide des bonnes pratiques en cybersécurité',
            'file_path' => 'resources/modules/1/guide-bonnes-pratiques.pdf',
            'order' => 2,
        ]);

        Resource::create([
            'module_id' => $module1->id,
            'type' => 'fiche',
            'title' => 'Fiche récapitulative - Les 10 règles d\'or',
            'file_path' => 'resources/modules/1/fiche-regles-or.html',
            'order' => 3,
        ]);

        Resource::create([
            'module_id' => $module2->id,
            'type' => 'video',
            'title' => 'Comment reconnaître un email de phishing',
            'file_path' => 'resources/modules/2/reconnaitre-phishing.mp4',
            'duration' => 480,
            'order' => 1,
        ]);

        Resource::create([
            'module_id' => $module2->id,
            'type' => 'pdf',
            'title' => 'Exemples réels d\'attaques de phishing',
            'file_path' => 'resources/modules/2/exemples-phishing.pdf',
            'order' => 2,
        ]);

        Resource::create([
            'module_id' => $module3->id,
            'type' => 'video',
            'title' => 'Créer un mot de passe inviolable',
            'file_path' => 'resources/modules/3/mots-de-passe.mp4',
            'duration' => 360,
            'order' => 1,
        ]);

        // ── 6. Create Quizzes with Questions & Answers ──────

        // Quiz for Module 1
        $quiz1 = Quiz::create([
            'module_id' => $module1->id,
            'title' => 'Quiz - Introduction à la Cybersécurité',
            'pass_score' => 70,
            'max_attempts' => 3,
            'shuffle_questions' => true,
        ]);

        $this->createQuestion($quiz1, 'Quel est le type de cyberattaque le plus courant ?', 'qcm', [
            ['text' => 'Phishing', 'is_correct' => true],
            ['text' => 'Attaque DDoS', 'is_correct' => false],
            ['text' => 'Injection SQL', 'is_correct' => false],
            ['text' => 'Man-in-the-middle', 'is_correct' => false],
        ], 'Le phishing représente plus de 80% des cyberattaques signalées.', 1);

        $this->createQuestion($quiz1, 'Un mot de passe fort doit contenir au minimum 8 caractères.', 'vrai_faux', [
            ['text' => 'Vrai', 'is_correct' => false],
            ['text' => 'Faux', 'is_correct' => true],
        ], 'Les recommandations actuelles préconisent un minimum de 12 caractères.', 2);

        $this->createQuestion($quiz1, 'Que signifie l\'acronyme RGPD ?', 'reponse_unique', [
            ['text' => 'Règlement Général sur la Protection des Données', 'is_correct' => true],
            ['text' => 'Réseau Global de Protection Digitale', 'is_correct' => false],
            ['text' => 'Réglementation Générale des Processus Digitaux', 'is_correct' => false],
        ], 'Le RGPD est le Règlement Général sur la Protection des Données, en vigueur depuis 2018.', 3);

        $this->createQuestion($quiz1, 'Lequel de ces éléments N\'EST PAS une bonne pratique de cybersécurité ?', 'qcm', [
            ['text' => 'Utiliser le même mot de passe partout', 'is_correct' => true],
            ['text' => 'Activer l\'authentification à deux facteurs', 'is_correct' => false],
            ['text' => 'Mettre à jour régulièrement ses logiciels', 'is_correct' => false],
            ['text' => 'Vérifier l\'expéditeur des emails', 'is_correct' => false],
        ], 'Réutiliser le même mot de passe sur plusieurs services est une pratique dangereuse.', 4);

        $this->createQuestion($quiz1, 'L\'ingénierie sociale exploite les failles humaines plutôt que techniques.', 'vrai_faux', [
            ['text' => 'Vrai', 'is_correct' => true],
            ['text' => 'Faux', 'is_correct' => false],
        ], 'L\'ingénierie sociale manipule les personnes pour obtenir des informations confidentielles.', 5);

        // Quiz for Module 2
        $quiz2 = Quiz::create([
            'module_id' => $module2->id,
            'title' => 'Quiz - Reconnaître le Phishing',
            'pass_score' => 70,
            'max_attempts' => 3,
            'shuffle_questions' => true,
        ]);

        $this->createQuestion($quiz2, 'Quel indice permet souvent d\'identifier un email de phishing ?', 'qcm', [
            ['text' => 'Une adresse email suspecte de l\'expéditeur', 'is_correct' => true],
            ['text' => 'Un email envoyé en semaine', 'is_correct' => false],
            ['text' => 'Un email sans pièce jointe', 'is_correct' => false],
            ['text' => 'Un email court', 'is_correct' => false],
        ], 'Vérifier l\'adresse email de l\'expéditeur est le premier réflexe à avoir.', 1);

        $this->createQuestion($quiz2, 'Le spear phishing cible des individus spécifiques.', 'vrai_faux', [
            ['text' => 'Vrai', 'is_correct' => true],
            ['text' => 'Faux', 'is_correct' => false],
        ], 'Contrairement au phishing classique, le spear phishing est personnalisé pour une cible précise.', 2);

        $this->createQuestion($quiz2, 'Que devez-vous faire si vous recevez un email suspect ?', 'qcm', [
            ['text' => 'Le signaler au service informatique', 'is_correct' => true],
            ['text' => 'Cliquer sur le lien pour vérifier', 'is_correct' => false],
            ['text' => 'Le transférer à un collègue', 'is_correct' => false],
            ['text' => 'Répondre pour confirmer votre identité', 'is_correct' => false],
        ], 'Toujours signaler les emails suspects sans cliquer sur les liens.', 3);

        $this->createQuestion($quiz2, 'Un email de phishing peut imiter parfaitement un email officiel d\'une entreprise.', 'vrai_faux', [
            ['text' => 'Vrai', 'is_correct' => true],
            ['text' => 'Faux', 'is_correct' => false],
        ], 'Les attaquants sont capables de reproduire fidèlement le design des emails officiels.', 4);

        $this->createQuestion($quiz2, 'Quel protocole vérifie l\'authenticité d\'un email ?', 'reponse_unique', [
            ['text' => 'DMARC', 'is_correct' => true],
            ['text' => 'HTTP', 'is_correct' => false],
            ['text' => 'FTP', 'is_correct' => false],
        ], 'DMARC (Domain-based Message Authentication) aide à vérifier l\'authenticité des emails.', 5);

        // ── 7. Create Sample Progress ───────────────────────

        Progress::create([
            'user_id' => $employee1->id,
            'module_id' => $module1->id,
            'status' => 'in_progress',
            'completion_rate' => 50.00,
            'started_at' => now()->subDays(5),
        ]);

        Progress::create([
            'user_id' => $employee2->id,
            'module_id' => $module1->id,
            'status' => 'completed',
            'completion_rate' => 100.00,
            'started_at' => now()->subDays(10),
            'completed_at' => now()->subDays(3),
        ]);

        Progress::create([
            'user_id' => $employee3->id,
            'module_id' => $module1->id,
            'status' => 'not_started',
            'completion_rate' => 0.00,
        ]);

        // ── 8. Create Sample Notifications ──────────────────

        Notification::create([
            'user_id' => $employee1->id,
            'title' => 'Module obligatoire à compléter',
            'message' => 'Le module "Introduction à la Cybersécurité" doit être complété avant le ' . now()->addDays(30)->format('d/m/Y'),
            'type' => 'reminder',
        ]);

        Notification::create([
            'user_id' => $employee3->id,
            'title' => 'Nouveau module disponible',
            'message' => 'Un nouveau module "Reconnaître le Phishing" vous a été assigné.',
            'type' => 'info',
            'link' => '/modules/2',
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('   📧 Admin:    admin@shieldx.com / password');
        $this->command->info('   📧 Manager:  manager@shieldx.com / password');
        $this->command->info('   📧 Employee: zakariae@shieldx.com / password');
    }

    /**
     * Helper to create a question with its answers.
     */
    private function createQuestion(Quiz $quiz, string $text, string $type, array $answers, string $explanation, int $order): void
    {
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'text' => $text,
            'type' => $type,
            'explanation' => $explanation,
            'order' => $order,
        ]);

        foreach ($answers as $i => $answer) {
            Answer::create([
                'question_id' => $question->id,
                'text' => $answer['text'],
                'is_correct' => $answer['is_correct'],
                'order' => $i + 1,
            ]);
        }
    }
}
