<!-- Le modèle permet d'accéder aux données dans la base, c'est là que se font les requêtes SQL -->

<?php

include_once 'bd.inc.php';


/**
 * Récupère le nom d'un praticien
 */
function getAllNomPraticien()
{
    try {
        $pdo = connexionPDO();
        $req = "SELECT PRA_NUM, PRA_NOM, PRA_PRENOM FROM praticien ORDER BY PRA_NOM";
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getAllNomPraticien) : " . $e->getMessage());
    }
}


/**
 * Récupère le nom d'un médicament présenté
 */
function getAllNomMedicament()
{
    try{
        $pdo = connexionPDO();
        $req = 'SELECT MED_NOMCOMMERCIAL FROM medicament ORDER BY MED_DEPOTLEGAL';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    }catch (PDOException $e) {
        die("Erreur SQL (getAllNomMedicament) : " . $e->getMessage());
    }
}


/**
 * Récupère le code d'un médicament présenté
 */
function getAllCodeMedicament()
{
    try{
        $pdo = connexionPDO();
        $req = 'SELECT MED_DEPOTLEGAL FROM medicament ORDER BY MED_DEPOTLEGAL';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    }catch (PDOException $e) {
        die("Erreur SQL (getAllCodeMedicament) : " . $e->getMessage());
    }
}


/**
 * Récupère le date de visite
 */
function getDateVisite()
{
    try{
        $pdo = connexionPDO();
        $req = 'SELECT RAP_DATEVISITE FROM rapport_visite ORDER BY RAP_DATEVISITE';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    }catch (PDOException $e) {
        die("Erreur SQL (getDateVisite) : " . $e->getMessage());
    }
}


/**
 * Récupère le date de saisie
 */
function getDateSaisie()
{
    try{
        $pdo = connexionPDO();
        $req = 'SELECT RAP_DATESAISIE FROM rapport_visite ORDER BY RAP_DATEVISITE';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    }catch (PDOException $e) {
        die("Erreur SQL (getDateSaisie) : " . $e->getMessage());
    }
}


/**
 * Récupère le numéro de rapport
 */
function getNumRapport()
{
    try{
        $pdo = connexionPDO();
        $req = 'SELECT RAP_NUM FROM rapport_visite ORDER BY RAP_NUM';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    }catch (PDOException $e) {
        die("Erreur SQL (getNumRapport) : " . $e->getMessage());
    }
}


/**
 * Récupère le motif 
 */
function getMotif()
{
    try{
        $pdo = connexionPDO();
        $req = 'SELECT MOT_LIBELLE FROM motif ORDER BY MOT_CODE';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e){
        die("Erreur SQL (getMotif) : " . $e->getMessage());
    }
}





?>