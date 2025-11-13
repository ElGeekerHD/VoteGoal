<?php

return [
    'title' => 'Objectifs de Vote',
    
    'nav' => [
        'title' => 'Vote Goal',
    ],

    'permissions' => [
        'admin' => 'Gérer les objectifs de vote',
    ],

    'goal' => [
        'title' => 'Objectif',
        'target' => 'Objectif',
        'current' => 'Votes actuels',
        'progress' => 'Progression',
        'period' => 'Période',
        'status' => 'Statut',
        'active' => 'Actif',
        'inactive' => 'Inactif',
        'completed' => 'Complété',
        'remaining' => 'Restant',
    ],

    'fields' => [
        'title' => 'Titre',
        'target_votes' => 'Objectif de votes',
        'current_votes' => 'Votes actuels',
        'start_date' => 'Date de début',
        'end_date' => 'Date de fin',
        'is_active' => 'Actif',
        'threshold' => 'Seuil',
        'commands' => 'Commandes',
    ],

    'rewards' => [
        'title' => 'Récompenses',
        'threshold' => 'Seuil de votes',
        'commands' => 'Commandes à exécuter',
        'commands_help' => 'Une commande par ligne',
        'add' => 'Ajouter un palier',
        'upcoming' => 'Récompenses à venir',
        'completed' => 'Complété le',
    ],

    'actions' => [
        'create' => 'Créer un objectif',
        'edit' => 'Modifier',
        'delete' => 'Supprimer',
        'reset' => 'Réinitialiser',
        'save' => 'Enregistrer',
        'cancel' => 'Annuler',
    ],

    'messages' => [
        'created' => 'Objectif créé avec succès',
        'updated' => 'Objectif mis à jour avec succès',
        'deleted' => 'Objectif supprimé avec succès',
        'reset' => 'Objectif réinitialisé avec succès',
        'no_goals' => 'Aucun objectif créé',
        'confirm_delete' => 'Êtes-vous sûr de vouloir supprimer cet objectif ?',
        'confirm_reset' => 'Êtes-vous sûr de vouloir réinitialiser cet objectif ?',
    ],

    'widget' => [
        'title' => 'Objectif communautaire',
        'until' => 'Jusqu\'au',
        'completed_percent' => 'complété',
    ],
];