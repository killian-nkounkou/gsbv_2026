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
 * Récupère le code d'un médicament présenté
 */
function getAllCodeMedicament()
{
    try {
        $pdo = connexionPDO();
        $req = 'SELECT MED_DEPOTLEGAL FROM medicament ORDER BY MED_DEPOTLEGAL';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getAllCodeMedicament) : " . $e->getMessage());
    }
}


/**
 * Récupère la date de visite
 */
function getDateVisite()
{
    try {
        $pdo = connexionPDO();
        $req = 'SELECT RAP_DATEVISITE FROM rapport_visite ORDER BY RAP_DATEVISITE';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getDateVisite) : " . $e->getMessage());
    }
}


/**
 * Récupère la date de saisie
 */
function getDateSaisie()
{
    try {
        $pdo = connexionPDO();
        $req = 'SELECT RAP_DATESAISIE FROM rapport_visite ORDER BY RAP_DATEVISITE';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getDateSaisie) : " . $e->getMessage());
    }
}


/**
 * Récupère le numéro de rapport
 */
function getNumRapport()
{
    try {
        $pdo = connexionPDO();
        $req = 'SELECT RAP_NUM FROM rapport_visite ORDER BY RAP_NUM';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getNumRapport) : " . $e->getMessage());
    }
}


/**
 * Récupère le motif 
 */
function getMotif()
{
    try {
        $pdo = connexionPDO();
        $req = 'SELECT MOT_LIBELLE FROM motif ORDER BY MOT_CODE';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getMotif) : " . $e->getMessage());
    }
}


/**
 * Récupère le nombre de rapports
 */
function getNbRapport()
{
    try {
        $pdo = connexionPDO();
        $req = 'SELECT COUNT(*) FROM rapport_visite';
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getNbRapport) : " . $e->getMessage());
    }
}


/* ============================================================================
   FONCTIONS POUR L'HISTORIQUE DES RAPPORTS (RÉGION / SECTEUR)
   ============================================================================ */

/**
 * Récupère la liste des visiteurs de la région (délégué) ou du secteur (responsable)
 */
function getVisiteursAccessibles($matricule, $habilitation)
{
    try {
        $pdo = connexionPDO();

        // On récupère d'abord la région et le secteur de l'utilisateur connecté
        $sqlUser = "SELECT c.REG_CODE, r.SEC_CODE
                    FROM collaborateur c
                    LEFT JOIN region r ON r.REG_CODE = c.REG_CODE
                    WHERE c.COL_MATRICULE = :matricule";
        $stmtUser = $pdo->prepare($sqlUser);
        $stmtUser->execute([':matricule' => $matricule]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if ($habilitation == 3) {
            // Responsable de secteur : tous les collaborateurs du secteur
            $sql = "SELECT c.COL_MATRICULE, c.COL_NOM, c.COL_PRENOM
                    FROM collaborateur c
                    LEFT JOIN region r ON r.REG_CODE = c.REG_CODE
                    WHERE r.SEC_CODE = :sec OR c.SEC_CODE = :sec
                    ORDER BY c.COL_NOM, c.COL_PRENOM";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':sec' => $user['SEC_CODE']]);
        } else {
            // Délégué régional : tous les collaborateurs de sa région
            $sql = "SELECT COL_MATRICULE, COL_NOM, COL_PRENOM
                    FROM collaborateur
                    WHERE REG_CODE = :reg
                    ORDER BY COL_NOM, COL_PRENOM";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':reg' => $user['REG_CODE']]);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getVisiteursAccessibles) : " . $e->getMessage());
    }
}


/**
 * Recherche les rapports de visite entre deux dates (et éventuellement pour un visiteur précis)
 */
function getHistoriqueRapports($matricule, $habilitation, $dateDebut, $dateFin, $visiteurMatricule = '')
{
    try {
        $pdo = connexionPDO();

        // Région et secteur de l'utilisateur connecté
        $sqlUser = "SELECT c.REG_CODE, r.SEC_CODE
                    FROM collaborateur c
                    LEFT JOIN region r ON r.REG_CODE = c.REG_CODE
                    WHERE c.COL_MATRICULE = :matricule";
        $stmtUser = $pdo->prepare($sqlUser);
        $stmtUser->execute([':matricule' => $matricule]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        // Requête principale simple avec jointures classiques
        $sql = "SELECT rv.RAP_NUM,
                       rv.COL_MATRICULE,
                       rv.RAP_DATEVISITE,
                       rv.RAP_MOTIF_AUTRE,
                       rv.MED_DEPOTLEGAL1,
                       rv.MED_DEPOTLEGAL2,
                       c.COL_NOM,
                       c.COL_PRENOM,
                       p.PRA_NUM,
                       p.PRA_NOM,
                       p.PRA_PRENOM,
                       m1.MED_NOMCOMMERCIAL AS MED_NOM1,
                       m2.MED_NOMCOMMERCIAL AS MED_NOM2
                FROM rapport_visite rv
                JOIN collaborateur c ON c.COL_MATRICULE = rv.COL_MATRICULE
                LEFT JOIN region r ON r.REG_CODE = c.REG_CODE
                JOIN praticien p ON p.PRA_NUM = rv.PRA_NUM
                LEFT JOIN medicament m1 ON m1.MED_DEPOTLEGAL = rv.MED_DEPOTLEGAL1
                LEFT JOIN medicament m2 ON m2.MED_DEPOTLEGAL = rv.MED_DEPOTLEGAL2
                WHERE rv.RAP_DATEVISITE >= :dateDebut
                  AND rv.RAP_DATEVISITE <= :dateFin";

        $params = [
            ':dateDebut' => $dateDebut,
            ':dateFin'   => $dateFin
        ];

        // Filtre selon le rôle (région ou secteur)
        if ($habilitation == 3) {
            $sql .= " AND (r.SEC_CODE = :sec OR c.SEC_CODE = :sec)";
            $params[':sec'] = $user['SEC_CODE'];
        } else {
            $sql .= " AND c.REG_CODE = :reg";
            $params[':reg'] = $user['REG_CODE'];
        }

        // Filtre si un visiteur précis a été choisi dans la liste
        if ($visiteurMatricule != '') {
            $sql .= " AND rv.COL_MATRICULE = :visiteur";
            $params[':visiteur'] = $visiteurMatricule;
        }

        $sql .= " ORDER BY rv.RAP_DATEVISITE DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getHistoriqueRapports) : " . $e->getMessage());
    }
}


/**
 * Récupère toutes les informations d'un rapport précis pour la page détail
 */
function getDetailRapport($colMatricule, $rapNum)
{
    try {
        $pdo = connexionPDO();

        $sql = "SELECT rv.*,
                       c.COL_NOM, c.COL_PRENOM,
                       p.PRA_NOM, p.PRA_PRENOM, p.PRA_VILLE,
                       m1.MED_NOMCOMMERCIAL AS MED_NOM1,
                       m2.MED_NOMCOMMERCIAL AS MED_NOM2
                FROM rapport_visite rv
                JOIN collaborateur c ON c.COL_MATRICULE = rv.COL_MATRICULE
                JOIN praticien p ON p.PRA_NUM = rv.PRA_NUM
                LEFT JOIN medicament m1 ON m1.MED_DEPOTLEGAL = rv.MED_DEPOTLEGAL1
                LEFT JOIN medicament m2 ON m2.MED_DEPOTLEGAL = rv.MED_DEPOTLEGAL2
                WHERE rv.COL_MATRICULE = :col
                  AND rv.RAP_NUM = :num";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':col' => $colMatricule,
            ':num' => $rapNum
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getDetailRapport) : " . $e->getMessage());
    }
}


/**
 * Récupère les échantillons offerts lors d'un rapport
 */
function getEchantillonsOffertsRapport($colMatricule, $rapNum)
{
    try {
        $pdo = connexionPDO();

        $sql = "SELECT o.MED_DEPOTLEGAL, o.OFF_QTE, m.MED_NOMCOMMERCIAL
                FROM offrir o
                JOIN medicament m ON m.MED_DEPOTLEGAL = o.MED_DEPOTLEGAL
                WHERE o.COL_MATRICULE = :col
                  AND o.RAP_NUM = :num";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':col' => $colMatricule,
            ':num' => $rapNum
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getEchantillonsOffertsRapport) : " . $e->getMessage());
    }
}
?>