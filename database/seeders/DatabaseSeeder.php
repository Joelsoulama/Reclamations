<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Demande;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les filières
        $informatique = Filiere::create([
            'nom' => 'Informatique',
            'code' => 'INFO'
        ]);
        
        $gestion = Filiere::create([
            'nom' => 'Gestion',
            'code' => 'GEST'
        ]);

        // Créer les matières
        $php = Matiere::create([
            'nom' => 'Programmation PHP',
            'code' => 'PHP101',
            'filiere_id' => $informatique->id
        ]);
        
        $laravel = Matiere::create([
            'nom' => 'Framework Laravel',
            'code' => 'LAR201',
            'filiere_id' => $informatique->id
        ]);
        
        $javascript = Matiere::create([
            'nom' => 'JavaScript Avancé',
            'code' => 'JS301',
            'filiere_id' => $informatique->id
        ]);
        
        $react = Matiere::create([
            'nom' => 'React.js',
            'code' => 'REACT201',
            'filiere_id' => $informatique->id
        ]);
        
        $python = Matiere::create([
            'nom' => 'Programmation Python',
            'code' => 'PY101',
            'filiere_id' => $informatique->id
        ]);
        
        $comptabilite = Matiere::create([
            'nom' => 'Comptabilité Générale',
            'code' => 'COMP101',
            'filiere_id' => $gestion->id
        ]);
        
        $marketing = Matiere::create([
            'nom' => 'Marketing Digital',
            'code' => 'MKT201',
            'filiere_id' => $gestion->id
        ]);
        
        $finance = Matiere::create([
            'nom' => 'Finance d\'Entreprise',
            'code' => 'FIN301',
            'filiere_id' => $gestion->id
        ]);
        
        $management = Matiere::create([
            'nom' => 'Management des Organisations',
            'code' => 'MGT101',
            'filiere_id' => $gestion->id
        ]);
        
        $economie = Matiere::create([
            'nom' => 'Économie Générale',
            'code' => 'ECO101',
            'filiere_id' => $gestion->id
        ]);

        // Créer le Directeur Académique
        $da = User::create([
            'name' => 'Directeur Académique',
            'email' => 'da@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'directeur_academique'
        ]);

        // Créer l'agent de scolarité
        $scolarite = User::create([
            'name' => 'Agent Scolarité',
            'email' => 'scolarite@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'scolarite'
        ]);

        // Créer des enseignants
        $enseignant1 = User::create([
            'name' => 'Prof. Ahmed Benali',
            'email' => 'ahmed.benali@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant2 = User::create([
            'name' => 'Prof. Fatima Zahra',
            'email' => 'fatima.zahra@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant3 = User::create([
            'name' => 'Prof. Mohamed Alami',
            'email' => 'mohamed.alami@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant4 = User::create([
            'name' => 'Prof. Khadija Bennani',
            'email' => 'khadija.bennani@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant5 = User::create([
            'name' => 'Prof. Youssef Tazi',
            'email' => 'youssef.tazi@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant6 = User::create([
            'name' => 'Prof. Amina Idrissi',
            'email' => 'amina.idrissi@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant7 = User::create([
            'name' => 'Prof. Hassan Ouali',
            'email' => 'hassan.ouali@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant8 = User::create([
            'name' => 'Prof. Nadia Cherkaoui',
            'email' => 'nadia.cherkaoui@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant9 = User::create([
            'name' => 'Prof. Omar Fassi',
            'email' => 'omar.fassi@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);
        
        $enseignant10 = User::create([
            'name' => 'Prof. Laila Berrada',
            'email' => 'laila.berrada@ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'enseignant'
        ]);

        // Associer les enseignants aux matières
        $enseignant1->matieres()->attach([$php->id]);
        $enseignant2->matieres()->attach([$laravel->id]);
        $enseignant3->matieres()->attach([$javascript->id]);
        $enseignant4->matieres()->attach([$react->id]);
        $enseignant5->matieres()->attach([$python->id]);
        $enseignant6->matieres()->attach([$comptabilite->id]);
        $enseignant7->matieres()->attach([$marketing->id]);
        $enseignant8->matieres()->attach([$finance->id]);
        $enseignant9->matieres()->attach([$management->id]);
        $enseignant10->matieres()->attach([$economie->id]);

        // Créer des étudiants
        $etudiant1 = User::create([
            'name' => 'Youssef Alami',
            'email' => 'youssef.alami@student.ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'etudiant',
            'filiere_id' => $informatique->id,
            'niveau' => 'L3'
        ]);
        
        $etudiant2 = User::create([
            'name' => 'Aicha Bennani',
            'email' => 'aicha.bennani@student.ibam.ma',
            'password' => Hash::make('password'),
            'role' => 'etudiant',
            'filiere_id' => $gestion->id,
            'niveau' => 'L2'
        ]);

        // Créer des notes
        Note::create([
            'etudiant_id' => $etudiant1->id,
            'matiere_id' => $php->id,
            'valeur' => 12.50
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant1->id,
            'matiere_id' => $laravel->id,
            'valeur' => 8.00
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant1->id,
            'matiere_id' => $javascript->id,
            'valeur' => 15.75
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant1->id,
            'matiere_id' => $react->id,
            'valeur' => 11.25
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant1->id,
            'matiere_id' => $python->id,
            'valeur' => 13.50
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant2->id,
            'matiere_id' => $comptabilite->id,
            'valeur' => 14.75
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant2->id,
            'matiere_id' => $marketing->id,
            'valeur' => 16.00
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant2->id,
            'matiere_id' => $finance->id,
            'valeur' => 9.50
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant2->id,
            'matiere_id' => $management->id,
            'valeur' => 12.75
        ]);
        
        Note::create([
            'etudiant_id' => $etudiant2->id,
            'matiere_id' => $economie->id,
            'valeur' => 10.25
        ]);

        // Créer des demandes en cours
        Demande::create([
            'objet' => 'Réclamation note Laravel',
            'motif' => 'Je pense mériter une meilleure note car j\'ai bien répondu aux questions',
            'justification' => 'J\'ai fourni un code fonctionnel et respecté toutes les consignes',
            'etudiant_id' => $etudiant1->id,
            'matiere_id' => $laravel->id,
            'note_concernee' => 8.00,
            'statut' => 'en_cours',
            'enseignant_id' => $enseignant2->id
        ]);
        
        Demande::create([
            'objet' => 'Contestation note Finance',
            'motif' => 'Erreur de calcul dans la correction',
            'justification' => 'Mes calculs sont corrects selon le barème',
            'etudiant_id' => $etudiant2->id,
            'matiere_id' => $finance->id,
            'note_concernee' => 9.50,
            'statut' => 'en_cours',
            'enseignant_id' => $enseignant8->id
        ]);
        
        Demande::create([
            'objet' => 'Révision note React',
            'motif' => 'Question mal comprise',
            'justification' => 'Ma réponse correspond à une autre interprétation valide',
            'etudiant_id' => $etudiant1->id,
            'matiere_id' => $react->id,
            'note_concernee' => 11.25,
            'statut' => 'recevable',
            'enseignant_id' => $enseignant4->id
        ]);
    }
}
