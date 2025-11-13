<?php

return [
    'nav' => [
        'title' => 'Objectifs de Vote',
    ],

    'permissions' => [
        'admin' => 'Gérer les objectifs de vote',
    ],

    'goals' => [
        'title' => 'Objectifs de Vote',
        'create' => 'Créer un objectif',
        'edit' => 'Modifier l\'objectif',
        
        'created' => 'L\'objectif a été créé avec succès.',
        'updated' => 'L\'objectif a été mis à jour avec succès.',
        'deleted' => 'L\'objectif a été supprimé avec succès.',
        'reset' => 'L\'objectif a été réinitialisé avec succès.',

        'fields' => [
            'title' => 'Titre',
            'target_votes' => 'Objectif de votes',
            'current_votes' => 'Votes actuels',
            'start_date' => 'Date de début',
            'end_date' => 'Date de fin',
            'is_active' => 'Activer cet objectif',
            'progress' => 'Progression',
            'period' => 'Période',
            'status' => 'Statut',
            'active' => 'Actif',
            'inactive' => 'Inactif',
        ],

        'rewards' => [
            'title' => 'Paliers de récompenses',
            'threshold' => 'Seuil de votes',
            'commands' => 'Commandes (une par ligne)',
            'commands_help' => 'Commandes à exécuter sur les serveurs',
            'add' => 'Ajouter un palier',
            'completed' => 'Complété le',
        ],

        'confirm' => [
            'delete' => 'Êtes-vous sûr de vouloir supprimer cet objectif ?',
            'reset' => 'Êtes-vous sûr de vouloir réinitialiser cet objectif ?',
        ],

        'empty' => 'Aucun objectif créé pour le moment.',
    ],

    'actions' => [
        'save' => 'Enregistrer',
        'cancel' => 'Annuler',
    ],
];