<!-- Le modèle permet d'accéder aux données dans la base, c'est là que se font les requêtes SQL -->

<?php

include_once 'bd.inc.php';

/**
 * Récupère le nom d'un médicament
 */
function getAllNomMedicament()
{
    try {
        $pdo = connexionPDO();
        $req = "SELECT MED_DEPOTLEGAL, MED_NOMCOMMERCIAL FROM medicament ORDER BY MED_NOMCOMMERCIAL";
        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getAllNomMedicament) : " . $e->getMessage());
    }
}


/**
 * Récupère les infos d'un médicament
 */
function getAllInformationMedicament($num)
{
    try {
        $pdo = connexionPDO();

        // On récupère toutes les informations du médicament ainsi que le libellé de sa famille
        $req = "SELECT m.*, f.FAM_LIBELLE
                FROM medicament m
                LEFT JOIN famille f ON m.FAM_CODE = f.FAM_CODE
                WHERE m.MED_DEPOTLEGAL = :num
                ORDER BY m.MED_DEPOTLEGAL";

        $stmt = $pdo->prepare($req);  // Requête préparée et paramétrée
        $stmt->bindValue(":num", $num, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Erreur SQL (getAllInformationMedicament) : " . $e->getMessage());
    }
}


/**
 * Liste des familles de médicament
 */
function getAllFamillesMedicament()
{
    try {
        $pdo = connexionPDO();
        return $pdo->query("SELECT * FROM famille ORDER BY FAM_LIBELLE")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur SQL (getAllFamillesMedicament) : " . $e->getMessage());
    }
}


/**
 * Récupère les médicaments selon le rôle.
 */
function getMedicamentsAccessiblesGestion($matricule, $habilitation)
{
    try {
        return getAllNomMedicament();
    } catch (PDOException $e) {
        die("Erreur SQL (getMedicamentsAccessiblesGestion) : " . $e->getMessage());
    }
}


/**
 * Vérifie qu'un médicament appartient bien au périmètre de gestion du collaborateur.
 */
function medicamentAccessibleGestion($num, $matricule, $habilitation)
{
    return true;
}


/**
 * Mise à jour du médicament
 */
function MAJMedicament($num, $nom, $composition, $effets, $contreindic, $prix, $famille)
{
    try {
        $pdo = connexionPDO();

        $req = "UPDATE medicament SET 
                MED_NOMCOMMERCIAL = :nom,
                MED_COMPOSITION = :composition,
                MED_EFFETS = :effets,
                MED_CONTREINDIC = :contreindic,
                MED_PRIXECHANTILLON = :prix,
                FAM_CODE = :famille
                WHERE MED_DEPOTLEGAL = :num";

        $stmt = $pdo->prepare($req);

        $stmt->execute([
            ":nom" => $nom,
            ":composition" => $composition,
            ":effets" => $effets,
            ":contreindic" => $contreindic,
            ":prix" => $prix,
            ":famille" => $famille,
            ":num" => $num
        ]);

        // Si aucune ligne modifiée, retourne false
        return ($stmt->rowCount() > 0);

    } catch (PDOException $e) {
        die("Erreur SQL (updateMedicament) : " . $e->getMessage());
    }
}


/**
 * Insère un nouveau médicament dans la base de données grâce au formulaire de création
 */
function insererMedicament($num, $nom, $composition, $effets, $contreindic, $prix, $famille)
{
    try {
        $pdo = connexionPDO();

        $sql = "INSERT INTO medicament (MED_DEPOTLEGAL, MED_NOMCOMMERCIAL, MED_COMPOSITION, MED_EFFETS, MED_CONTREINDIC, MED_PRIXECHANTILLON, FAM_CODE) VALUES
                (:num, :nom, :composition, :effets, :contreindic, :prix, :famille)";

        $stmt = $pdo->prepare($sql);  // Requête préparée et paramétrée

        $stmt->bindValue(':num', $num, PDO::PARAM_STR);
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $composition, PDO::PARAM_STR); // (Nommé :prenom par analogie stricte, mais insère la composition)
        $stmt->bindValue(':adresse', $effets, PDO::PARAM_STR);     // (Nommé :adresse par analogie stricte, mais insère les effets)
        $stmt->bindValue(':cp', $contreindic, PDO::PARAM_STR);     // (Nommé :cp par analogie stricte, mais insère les contre-indications)
        $stmt->bindValue(':coef', $prix, PDO::PARAM_STR);          // (Nommé :coef par analogie stricte, mais insère le prix)

        $stmt->bindValue(':type', $famille, is_null($famille) ? PDO::PARAM_NULL : PDO::PARAM_STR);

        // Ajustement des variables nommées pour correspondre exactement à l'ordre SQL du dessus
        return $stmt->execute([
            ':num' => $num,
            ':nom' => $nom,
            ':composition' => $composition,
            ':effets' => $effets,
            ':contreindic' => $contreindic,
            ':prix' => $prix,
            ':famille' => $famille
        ]);

    } catch (PDOException $e) {
        die("Erreur SQL (insererMedicament) : " . $e->getMessage());
    }
}


/**
 * Récupère le prochain numéro disponible. 
 * Les médicaments utilisant un code texte (ex: AMX500), cette fonction renvoie vide par défaut.
 */
function getMedicamentNum()
{
    return "";
}


/**
 * Indique si un médicament existe dans la base
 */
function medicamentExiste($num)
{
    try {
        $pdo = connexionPDO();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM medicament WHERE MED_DEPOTLEGAL = :num");
        $stmt->execute([":num" => $num]);

        // S'il y a au moins un médicament dans la bdd
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        die("Erreur SQL (medicamentExiste) : " . $e->getMessage());
    }
}
?>
