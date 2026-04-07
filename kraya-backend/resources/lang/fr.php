<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : lang/fr.php
 * Description : Traductions françaises complètes
 */

return [

    /* ── Application ── */
    'app' => [
        'name'    => 'KRAYA',
        'tagline' => 'Votre plateforme de colocation étudiante',
    ],

    /* ── Navigation ── */
    'nav' => [
        'home'      => 'Accueil',
        'listings'  => 'Annonces',
        'dashboard' => 'Tableau de bord',
        'admin'     => 'Administration',
        'settings'  => 'Paramètres',
        'login'     => 'Connexion',
        'register'  => "S'inscrire",
        'logout'    => 'Déconnexion',
    ],

    /* ── Hero (landing) ── */
    'hero' => [
        'badge'          => 'Plateforme étudiante N°1',
        'title'          => "Trouvez votre\ncolocation idéale",
        'sub'            => 'Recherchez, comparez et réservez un logement étudiant en toute confiance. Simple, rapide et fiable.',
        'cta1'           => 'Explorer les annonces',
        'cta2'           => 'Publier une annonce',
        'whyTitle'       => 'Pourquoi choisir KRAYA ?',
        'ctaBannerTitle' => 'Prêt à trouver votre logement ?',
        'ctaBannerSub'   => "Rejoignez des milliers d'étudiants qui font confiance à KRAYA",
        'ctaBannerBtn'   => 'Créer mon compte gratuitement',
    ],

    /* ── Statistiques ── */
    'stats' => [
        ['n' => '2 400+', 'l' => 'Annonces actives'],
        ['n' => '8 200+', 'l' => 'Étudiants inscrits'],
        ['n' => '15+',    'l' => 'Villes disponibles'],
        ['n' => '96%',    'l' => 'Taux de satisfaction'],
    ],

    /* ── Features ── */
    'features' => [
        ['icon' => '🏠', 't' => 'Annonces vérifiées',  'd' => 'Chaque annonce est contrôlée pour garantir fiabilité et sécurité.'],
        ['icon' => '🔍', 't' => 'Recherche avancée',   'd' => 'Filtrez par ville, prix et type de logement facilement.'],
        ['icon' => '📱', 't' => 'Réservation simple',  'd' => 'Envoyez une demande directement au propriétaire en un clic.'],
        ['icon' => '🛡️', 't' => 'Plateforme sécurisée','d' => 'Vos données sont protégées selon les meilleurs standards.'],
    ],

    /* ── Recherche ── */
    'search' => [
        'city'      => 'Rechercher par ville...',
        'price'     => 'Prix max (MAD/mois)',
        'type'      => 'Type',
        'all'       => 'Tous les types',
        'studio'    => 'Studio',
        'apartment' => 'Appartement',
        'room'      => 'Chambre',
        'coloc'     => 'Colocation',
        'btn'       => 'Rechercher',
        'noResults' => 'Aucune annonce trouvée.',
        'results'   => 'annonce(s)',
    ],

    /* ── Détail annonce ── */
    'listing' => [
        'monthlyPrice'     => '/ mois',
        'available'        => 'Disponible',
        'unavailable'      => 'Indisponible',
        'details'          => 'Voir les détails',
        'amenities'        => 'Équipements',
        'desc'             => 'Description',
        'back'             => '← Retour',
        'sendReq'          => 'Envoyer la demande',
        'yourMsg'          => 'Votre message au propriétaire...',
        'reqDate'          => 'Date souhaitée',
        'reservationTitle' => 'Demande de réservation',
        'loginRequired'    => 'Connexion requise pour réserver.',
    ],

    /* ── Tableau de bord ── */
    'dash' => [
        'welcome'    => 'Bienvenue,',
        'myListings' => 'Mes annonces',
        'myRes'      => 'Mes réservations',
        'addListing' => '+ Nouvelle annonce',
        'edit'       => 'Modifier',
        'delete'     => 'Supprimer',
        'noListings' => "Vous n'avez aucune annonce publiée.",
        'noRes'      => 'Aucune réservation pour le moment.',
    ],

    /* ── Formulaire annonce ── */
    'addListing' => [
        'title'     => 'Ajouter une annonce',
        'editTitle' => "Modifier l'annonce",
        'titleField'=> 'Titre',
        'city'      => 'Ville',
        'price'     => 'Prix mensuel (MAD)',
        'type'      => 'Type',
        'desc'      => 'Description',
        'amenities' => 'Équipements (séparés par virgule)',
        'submit'    => 'Publier',
        'update'    => 'Mettre à jour',
        'cancel'    => 'Annuler',
    ],

    /* ── Administration ── */
    'admin' => [
        'title' => 'Administration',
        'tabs'  => [
            'stats'        => 'Statistiques',
            'users'        => 'Utilisateurs',
            'listings'     => 'Annonces',
            'reservations' => 'Réservations',
        ],
        'stats' => [
            'users'        => 'Utilisateurs',
            'listings'     => 'Annonces',
            'reservations' => 'Réservations',
            'pending'      => 'En attente',
        ],
        'actions' => [
            'ban'    => 'Bannir',
            'unban'  => 'Débannir',
            'approve'=> 'Approuver',
            'reject' => 'Rejeter',
            'del'    => 'Supprimer',
        ],
        'status' => [
            'active'   => 'Actif',
            'banned'   => 'Banni',
            'pending'  => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
        ],
    ],

    /* ── Paramètres ── */
    'settings' => [
        'title' => 'Paramètres',
        'tabs'  => [
            'security'      => 'Sécurité',
            'appearance'    => 'Apparence',
            'notifications' => 'Notifications',
            'data'          => 'Données',
        ],
        'security' => [
            'title' => 'Changer le mot de passe',
            'cur'   => 'Mot de passe actuel',
            'new_'  => 'Nouveau mot de passe',
            'conf'  => 'Confirmer le nouveau mot de passe',
            'btn'   => 'Mettre à jour',
        ],
        'appearance' => [
            'langTitle'   => 'Langue',
            'themeTitle'  => 'Thème',
            'light'       => 'Clair ☀️',
            'dark'        => 'Sombre 🌙',
            'auto'        => 'Auto 🔄',
            'colorTitle'  => 'Couleur principale',
            'logoTitle'   => 'Logo de la plateforme',
            'uploadLogo'  => 'Télécharger un logo',
            'removeLogo'  => 'Supprimer le logo',
            'presets'     => 'Couleurs prédéfinies',
        ],
        'notifications' => [
            'title'   => 'Sonnerie',
            'current' => 'Sonnerie actuelle',
            'upload'  => 'Télécharger une sonnerie',
            'test'    => 'Tester',
            'sounds'  => [
                'default' => 'Défaut',
                'chime'   => 'Carillon',
                'bell'    => 'Cloche',
                'pop'     => 'Pop',
                'none'    => 'Aucune',
            ],
        ],
        'data' => [
            'deleteTitle'   => 'Supprimer les données',
            'deleteDesc'    => 'Cette action est irréversible. Toutes les données seront supprimées définitivement.',
            'deleteBtn'     => 'Supprimer mes données',
            'recoverTitle'  => 'Récupérer les données',
            'recoverDesc'   => 'Restaurez vos données depuis une sauvegarde précédente.',
            'recoverBtn'    => 'Récupérer',
            'confirmTitle'  => 'Confirmer la suppression',
            'confirmDesc'   => 'Entrez votre mot de passe pour confirmer. Cette action est irréversible.',
            'confirmBtn'    => 'Confirmer la suppression',
            'cancel'        => 'Annuler',
            'passLabel'     => 'Mot de passe de confirmation',
            'success'       => 'Données supprimées avec succès.',
            'recover'       => 'Données récupérées avec succès.',
            'tip'           => '💡 Mot de passe démo: "password"',
        ],
    ],

    /* ── Authentification ── */
    'auth' => [
        'loginTitle'     => 'Bon retour !',
        'registerTitle'  => 'Créer un compte',
        'email'          => 'Adresse e-mail',
        'password'       => 'Mot de passe',
        'password_confirm'=> 'Confirmer le mot de passe',
        'name'           => 'Nom complet',
        'role'           => 'Je suis...',
        'student'        => 'Étudiant(e)',
        'owner'          => 'Propriétaire',
        'login'          => 'Se connecter',
        'register'       => 'Créer mon compte',
        'orLogin'        => 'Déjà un compte ?',
        'orRegister'     => 'Pas encore de compte ?',
        'demo'           => 'Accès démo rapide',
        'failed'         => 'Email ou mot de passe incorrect.',
    ],

    /* ── Toasts (notifications) ── */
    'toast' => [
        'saved'       => 'Enregistré !',
        'deleted'     => 'Supprimé !',
        'error'       => 'Erreur.',
        'sent'        => 'Demande envoyée !',
        'updated'     => 'Mis à jour !',
        'added'       => 'Annonce publiée !',
        'passUpdated' => 'Mot de passe mis à jour !',
    ],

    /* ── Footer ── */
    'footer' => [
        'desc'   => 'La plateforme de colocation étudiante de confiance.',
        'rights' => '© 2026 KRAYA — Tous droits réservés.',
        'made'   => 'Fait avec ❤️ pour les étudiants | ISAG 2025-2026',
        'team'   => 'Équipe : Salman Hajar | Encadrant : Mr Daif Othman',
    ],
];
