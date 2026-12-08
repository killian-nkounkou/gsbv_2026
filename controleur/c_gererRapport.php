<?php

// Accès réservé aux délégués ou responsables de secteur
if (empty($_SESSION['login'])) {
    include("vues/v_accesInterdit.php");
    exit;
}

// Modèle rapport
include_once __DIR__ . '/../modele/rapport.modele.inc.php';
// Modèle médicament
include_once __DIR__ . '/../modele/medicament.modele.inc.php';

// L'action par défaut est formulaireGestion
$action = $_REQUEST['action'] ?? 'formulaireGestion';

switch ($action) {

    case 'redigerrapport': {

        // $_SESSION['login'] contient probablement directement le matricule
        $matricule = $_SESSION['login'];
        // Récupère la liste complète des praticiens (fonction existante dans le modèle)
        $result = getAllNomPraticien();
        // Récupère le liste complète des médicaments 
        $medic = getAllNomMedicament();
        // Récupère le liste complète des motifs (fonction existante dans le modèle)
        $motif = getMotif();
        // Récupère le numéro du rapport (fonction existante dans le modèle)
        $nbRapport = getNbRapport();
        

        include("vues/v_formulaireRapportDeVisite.php");
        break;
    }


    case 'rechercherrapport': {

        // $_SESSION['login'] contient probablement directement le matricule
        $matricule = $_SESSION['login'];

        // Récupère la liste complète des praticiens (fonction existante dans le modèle)
        $result = getAllNomPraticien();

        include("vues/v_rapport.php");
        break;
    }

/* A modifier USR 5
    case 'rapportregion': {

        // $_SESSION['login'] contient probablement directement le matricule
        $matricule = $_SESSION['login'];

        // Récupère la liste complète des praticiens (fonction existante dans le modèle)
        $result = getAllNomPraticien();

        include("vues/v_rapport.php");
        break;
    }*/
}


?>