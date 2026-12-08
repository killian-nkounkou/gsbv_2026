<?php

// Modèle d'accès aux données pour la table praticien et ses tables associées
include_once 'bd.inc.php';

/**
 * Récupère l'identifiant, le nom et le prénom de tous les praticiens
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
 * Récupère toutes les informations d'un praticien ainsi que le libellé de son type
 */
function getAllInformationPraticien($num)
{
    try {
        $pdo = connexionPDO();

        $req = "SELECT p.*, t.TYP_LIBELLE
                FROM praticien p
                LEFT JOIN type_praticien t ON p.TYP_CODE = t.TYP_CODE
                WHERE p.PRA_NUM = :num
                ORDER BY p.PRA_NUM";

        $stmt = $pdo->prepare($req);
        $stmt->bindValue(":num", $num, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Erreur SQL (getAllInformationPraticien) : " . $e->getMessage());
    }
}

/**
 * Récupère la liste complète des types de praticiens
 */
function getAllTypesPraticien()
{
    try {
        $pdo = connexionPDO();
        return $pdo->query("SELECT * FROM type_praticien ORDER BY TYP_LIBELLE")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getAllTypesPraticien) : " . $e->getMessage());
    }
}

/**
 * Récupère les praticiens d'une région.
 * Comme la table praticien ne contient pas REG_CODE, on récupère le département
 * en prenant les 2 premiers chiffres du code postal complété à 5 chiffres (LPAD),
 * puis on convertit en entier (CAST) pour faire la jointure avec departement.NoDEPT.
 */
function getPraticiensDeLaRegion($regionSession)
{
    $pdo = connexionPDO();

    $sql = "SELECT p.PRA_NUM, p.PRA_NOM, p.PRA_PRENOM
            FROM praticien p
            JOIN departement d 
                ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
            JOIN region r 
                ON r.REG_CODE = d.REG_CODE
            WHERE r.REG_CODE = :regCode
               OR r.REG_NOM  = :regNom
            ORDER BY p.PRA_NOM";

    $req = $pdo->prepare($sql);
    $req->bindValue(':regCode', $regionSession, PDO::PARAM_STR);
    $req->bindValue(':regNom', $regionSession, PDO::PARAM_STR);
    $req->execute();

    return $req->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère le code région du collaborateur connecté
 */
function getCodeRegionDuCollaborateur($matricule)
{
    $pdo = connexionPDO();

    $sql = "SELECT REG_CODE
            FROM collaborateur
            WHERE COL_MATRICULE = :matricule";

    $req = $pdo->prepare($sql);
    $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
    $req->execute();

    return $req->fetchColumn();
}

/**
 * Récupère le code secteur du collaborateur connecté.
 * COALESCE renvoie c.SEC_CODE s'il est renseigné, sinon r.SEC_CODE (déduit depuis sa région).
 */
function getCodeSecteurDuCollaborateur($matricule)
{
    $pdo = connexionPDO();

    $sql = "SELECT COALESCE(c.SEC_CODE, r.SEC_CODE) AS SEC_CODE
            FROM collaborateur c
            LEFT JOIN region r
                ON r.REG_CODE = c.REG_CODE
            WHERE c.COL_MATRICULE = :matricule";

    $req = $pdo->prepare($sql);
    $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
    $req->execute();

    return $req->fetchColumn();
}

/**
 * Récupère tous les praticiens rattachés à un secteur donné (via le département du code postal)
 */
function getPraticiensDuSecteur($secteurSession)
{
    $pdo = connexionPDO();

    $sql = "SELECT p.PRA_NUM, p.PRA_NOM, p.PRA_PRENOM
            FROM praticien p
            JOIN departement d
                ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
            JOIN region r
                ON r.REG_CODE = d.REG_CODE
            JOIN secteur s
                ON s.SEC_CODE = r.SEC_CODE
            WHERE r.SEC_CODE = :secCode
               OR s.SEC_LIBELLE = :secLibelle
            ORDER BY p.PRA_NOM";

    $req = $pdo->prepare($sql);
    $req->bindValue(':secCode', $secteurSession, PDO::PARAM_STR);
    $req->bindValue(':secLibelle', $secteurSession, PDO::PARAM_STR);
    $req->execute();

    return $req->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Retourne les praticiens gérables selon le rôle : secteur entier pour habilitation 3, région sinon
 */
function getPraticiensAccessiblesGestion($matricule, $habilitation)
{
    if ((int) $habilitation === 3) {
        $secteur = getCodeSecteurDuCollaborateur($matricule);
        return getPraticiensDuSecteur($secteur);
    }

    $region = getCodeRegionDuCollaborateur($matricule);
    return getPraticiensDeLaRegion($region);
}

/**
 * Vérifie si un praticien appartient bien au périmètre (région ou secteur) du collaborateur
 * pour empêcher la modification d'un praticien hors zone via l'URL
 */
function praticienAccessibleGestion($num, $matricule, $habilitation)
{
    $pdo = connexionPDO();

    if ((int) $habilitation === 3) {
        $sql = "SELECT COUNT(*)
                FROM praticien p
                JOIN departement d
                    ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
                JOIN region rPraticien
                    ON rPraticien.REG_CODE = d.REG_CODE
                JOIN collaborateur c
                    ON c.COL_MATRICULE = :matricule
                LEFT JOIN region rCollaborateur
                    ON rCollaborateur.REG_CODE = c.REG_CODE
                WHERE p.PRA_NUM = :num
                  AND rPraticien.SEC_CODE = COALESCE(c.SEC_CODE, rCollaborateur.SEC_CODE)";
    } else {
        $sql = "SELECT COUNT(*)
                FROM praticien p
                JOIN departement d
                    ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
                JOIN region rPraticien
                    ON rPraticien.REG_CODE = d.REG_CODE
                JOIN collaborateur c
                    ON c.COL_MATRICULE = :matricule
                WHERE p.PRA_NUM = :num
                  AND rPraticien.REG_CODE = c.REG_CODE";
    }

    $req = $pdo->prepare($sql);
    $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
    $req->bindValue(':num', $num, PDO::PARAM_INT);
    $req->execute();

    return $req->fetchColumn() > 0;
}

/**
 * Vérifie lors de la création que le code postal saisi correspond bien à la région ou au secteur autorisé
 */
function codePostalAccessibleGestion($cp, $matricule, $habilitation)
{
    $pdo = connexionPDO();

    if ((int) $habilitation === 3) {
        $sql = "SELECT COUNT(*)
                FROM departement d
                JOIN region rPraticien
                    ON rPraticien.REG_CODE = d.REG_CODE
                JOIN collaborateur c
                    ON c.COL_MATRICULE = :matricule
                LEFT JOIN region rCollaborateur
                    ON rCollaborateur.REG_CODE = c.REG_CODE
                WHERE d.NoDEPT = CAST(LEFT(LPAD(:cp, 5, '0'), 2) AS UNSIGNED)
                  AND rPraticien.SEC_CODE = COALESCE(c.SEC_CODE, rCollaborateur.SEC_CODE)";
    } else {
        $sql = "SELECT COUNT(*)
                FROM departement d
                JOIN region rPraticien
                    ON rPraticien.REG_CODE = d.REG_CODE
                JOIN collaborateur c
                    ON c.COL_MATRICULE = :matricule
                WHERE d.NoDEPT = CAST(LEFT(LPAD(:cp, 5, '0'), 2) AS UNSIGNED)
                  AND rPraticien.REG_CODE = c.REG_CODE";
    }

    $req = $pdo->prepare($sql);
    $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
    $req->bindValue(':cp', $cp, PDO::PARAM_STR);
    $req->execute();

    return $req->fetchColumn() > 0;
}

/**
 * Met à jour les informations d'un praticien.
 * La condition PRA_CP = :ancienCp bloque la modification si le code postal a été changé
 * (empêche de déplacer le praticien dans une autre région).
 */
function updatePraticien($num, $nom, $prenom, $adresse, $cp, $ville, $coef, $coefConfiance, $type)
{
    try {
        $pdo = connexionPDO();

        $req = "UPDATE praticien SET 
                PRA_NOM = :nom,
                PRA_PRENOM = :prenom,
                PRA_ADRESSE = :adresse,
                PRA_CP = :cp,
                PRA_VILLE = :ville,
                PRA_COEFNOTORIETE = :coef,
                PRA_COEFCONFIANCE = :coefConfiance,
                TYP_CODE = :type
                WHERE PRA_NUM = :num AND PRA_CP = :ancienCp";

        $stmt = $pdo->prepare($req);

        $stmt->execute([
            ":nom" => $nom,
            ":prenom" => $prenom,
            ":adresse" => $adresse,
            ":cp" => $cp,
            ":ville" => $ville,
            ":coef" => $coef,
            ":coefConfiance" => $coefConfiance,
            ":type" => $type,
            ":num" => $num,
            ":ancienCp" => getAncienCpPraticien($num)
        ]);

        return ($stmt->rowCount() > 0);

    } catch (PDOException $e) {
        die("Erreur SQL (updatePraticien) : " . $e->getMessage());
    }
}

/**
 * Récupère le code postal actuel d'un praticien avant modification
 */
function getAncienCpPraticien($num)
{
    $pdo = connexionPDO();
    $stmt = $pdo->prepare("SELECT PRA_CP FROM praticien WHERE PRA_NUM = :num");
    $stmt->execute([":num" => $num]);
    return $stmt->fetchColumn();
}

/**
 * Récupère la liste complète des spécialités médicales
 */
function getAllSpecialites()
{
    $pdo = connexionPDO();
    return $pdo->query("SELECT * FROM specialite ORDER BY SPE_LIBELLE")->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère les codes des spécialités associées à un praticien (FETCH_COLUMN retourne un tableau simple)
 */
function getSpecialitesPraticien($num)
{
    $pdo = connexionPDO();
    $stmt = $pdo->prepare("SELECT SPE_CODE FROM posseder WHERE PRA_NUM = :num");
    $stmt->execute([":num" => $num]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Met à jour les spécialités d'un praticien uniquement si la sélection a changé.
 * On trie les deux tableaux (sort) pour comparer leur contenu quel que soit l'ordre de sélection.
 */
function updateSpecialitesPraticien($num, $specialites)
{
    $pdo = connexionPDO();

    $stmt = $pdo->prepare("SELECT SPE_CODE FROM posseder WHERE PRA_NUM = :num");
    $stmt->execute([":num" => $num]);
    $anciennes = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $anciennes = $anciennes ?? [];
    $specialites = $specialites ?? [];

    sort($anciennes);
    sort($specialites);

    // Si les spécialités n'ont pas changé, on évite une requête inutile
    if ($anciennes === $specialites) {
        return false;
    }

    // Suppression des anciennes associations puis réinsertion des nouvelles dans posseder
    $pdo->prepare("DELETE FROM posseder WHERE PRA_NUM = :num")
        ->execute([":num" => $num]);

    $insert = $pdo->prepare("
        INSERT INTO posseder (SPE_CODE, PRA_NUM, POS_DIPLOME, POS_COEFPRESCRIPTIO) 
        VALUES (:spe, :num, '', 0)
    ");

    foreach ($specialites as $s) {
        $insert->execute([
            ":spe" => $s,
            ":num" => $num
        ]);
    }

    return true;
}

/**
 * Récupère les praticiens de la région du collaborateur
 */
function getPraticiensDuCollaborateur($matricule)
{
    $regionCode = getCodeRegionDuCollaborateur($matricule);

    return getPraticiensDeLaRegion($regionCode);
}

/**
 * Insère un nouveau praticien en base de données.
 * Si aucun type n'est renseigné ($type === null), on passe PDO::PARAM_NULL pour insérer NULL en SQL.
 */
function insererPraticien($num, $nom, $prenom, $adresse, $cp, $ville, $coef, $coefConfiance, $type)
{
    try {
        $pdo = connexionPDO();

        $sql = "INSERT INTO praticien (PRA_NUM, PRA_NOM, PRA_PRENOM, PRA_ADRESSE, PRA_CP, PRA_VILLE, PRA_COEFNOTORIETE, PRA_COEFCONFIANCE, TYP_CODE) VALUES
                (:num, :nom, :prenom, :adresse, :cp, :ville, :coef, :coefConfiance, :type)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':num', $num, PDO::PARAM_INT);
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindValue(':adresse', $adresse, PDO::PARAM_STR);
        $stmt->bindValue(':cp', $cp, PDO::PARAM_STR);
        $stmt->bindValue(':ville', $ville, PDO::PARAM_STR);
        $stmt->bindValue(':coef', $coef, PDO::PARAM_STR);
        $stmt->bindValue(':coefConfiance', $coefConfiance, PDO::PARAM_STR);

        $stmt->bindValue(':type', $type, is_null($type) ? PDO::PARAM_NULL : PDO::PARAM_STR);

        return $stmt->execute();

    } catch (PDOException $e) {
        die("Erreur SQL (insererPraticien) : " . $e->getMessage());
    }
}

/**
 * Enregistre les spécialités sélectionnées pour un nouveau praticien dans la table posseder
 */
function insererSpecialitesPraticien($num, $specialites)
{
    $pdo = connexionPDO();

    if (!is_array($specialites))
        return;

    foreach ($specialites as $spe) {
        $sql = "INSERT INTO posseder (SPE_CODE, PRA_NUM, POS_DIPLOME, POS_COEFPRESCRIPTIO) VALUES
                (:spe, :num, '', 0)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':spe' => $spe,
            ':num' => $num
        ]);
    }
}

/**
 * Calcule le prochain numéro de praticien disponible (MAX + 1 car PRA_NUM n'est pas en AUTO_INCREMENT)
 */
function getPraticienNum()
{
    $pdo = connexionPDO();

    $sql = "SELECT MAX(PRA_NUM) AS maxNum
            FROM praticien";

    $req = $pdo->query($sql);
    $row = $req->fetch(PDO::FETCH_ASSOC);

    return ($row['maxNum'] !== null) ? $row['maxNum'] + 1 : 1;
}

/**
 * Vérifie si un numéro de praticien existe déjà dans la base
 */
function praticienExiste($num)
{
    try {
        $pdo = connexionPDO();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM praticien WHERE PRA_NUM = :num");
        $stmt->execute([":num" => $num]);

        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        die("Erreur SQL (praticienExiste) : " . $e->getMessage());
    }
}
?>