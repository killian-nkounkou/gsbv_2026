<?php

// Vérification de la connexion de l'utilisateur
if (empty($_SESSION['login'])) {
    include("vues/v_accesInterdit.php");
    exit;
}

// Inclusion du modèle médicament
include_once __DIR__ . '/../modele/medicament.modele.inc.php';

// Récupération de l'action (formulaireGestion par défaut)
$action = $_REQUEST['action'] ?? 'formulaireGestion';

switch ($action) {

    // Action 1 : Formulaire de sélection pour la simple consultation
    case 'formulairemedicament': {
        // Récupère la liste des médicaments
        $result = getAllNomMedicament();
        include("vues/v_formulaireMedicament.php");
        break;
    }

    // Affichage des détails du médicament sélectionné
    case 'affichermedicament': {
        if (!empty($_REQUEST['medicament'])) {
            $med = $_REQUEST['medicament'];
            // Récupère les infos du médicament choisi
            $info = getAllInformationMedicament($med);
            include("vues/v_afficherMedicament.php");
        } else {
            header("Location: index.php?uc=medicaments&action=formulairemedicament");
            exit;
        }
        break;
    }

    // Action 3 : Accueil de la gestion des médicaments (Tableau de bord)
    case 'formulaireGestion': {
        // Récupère tous les médicaments pour le tableau de gestion
        $result = getAllNomMedicament();
        include("vues/v_formulaireGererMedicament.php");
        break;
    }

    // Action 4 : Formulaire de modification d'un médicament
    case 'modifierMedicament': {
        // Récupération du code (dépôt légal) depuis l'URL (GET) ou le formulaire (POST)
        $num = $_REQUEST['num'] ?? $_POST['medicament'] ?? null;

        if (!$num) {
            header("Location: index.php?uc=gestionMedicaments&action=formulaireGestion");
            exit;
        }

        // Récupération des données du médicament et des familles pour les listes déroulantes
        $medicament = getAllInformationMedicament($num);
        $lesFamilles = getAllFamillesMedicament();

        include("vues/v_modifierMedicament.php");
        break;
    }

    // Action 5 : Traitement de la modification de la base de données
    case 'validerMedicament': {
        // Récupération simple des données du formulaire
        $num = $_POST['num'];
        $nom = $_POST['nom'];
        $composition = $_POST['composition'];
        $effets = $_POST['effets'];
        $contreindic = $_POST['contreindic'];
        $prix = $_POST['prix'];
        $famille = $_POST['famille'];

        // Appel de la fonction de mise à jour du modèle
        updateMedicament($num, $nom, $composition, $effets, $contreindic, $prix, $famille);

        // Redirection vers la liste
        header("Location: index.php?uc=gestionMedicaments&action=formulaireGestion");
        exit;
    }

    // Action 6 : Formulaire de création d'un nouveau médicament
    case 'creerMedicament': {
        $lesFamilles = getAllFamillesMedicament();
        include("vues/v_creerMedicament.php");
        break;
    }

    // Action 7 : Traitement de l'ajout dans la base de données
    case 'validerCreerMedicament': {
        // Récupération des données du formulaire
        $num = $_POST['num']; // Code dépôt légal 
        $nom = $_POST['nom']; // Nom commercial
        $composition = $_POST['composition']; // Composition
        $effets = $_POST['effets']; // Effets
        $contreindic = $_POST['contreindic']; // Contre indicateurs
        $prix = $_POST['prix']; // Prix echantillon
        $famille = $_POST['famille']; // Code famille

        // Insertion du nouveau produit
        insererMedicament($num, $nom, $composition, $effets, $contreindic, $prix, $famille);

        // Redirection de succès vers la liste globale
        header("Location: index.php?uc=gestionMedicaments&action=formulaireGestion");
        exit;
    }

    // Redirection par défaut si l'action n'existe pas
    default: {
        header("Location: index.php?uc=gestionMedicaments&action=formulaireGestion");
        exit;
    }
}
