<section class="bg-light">
    <div class="container">
        <div class="structure-hero pt-lg-5 pt-4">
            <h1 class="titre text-center">
                Formulaire de gestion des praticiens
            </h1>

            <?php if (!empty($_SESSION['alert'])): ?>
                <div class="alert alert-<?= htmlspecialchars($_SESSION['alert']['type']) ?> text-center">
                    <?= htmlspecialchars($_SESSION['alert']['text']) ?>
                </div>
                <?php unset($_SESSION['alert']); ?>
            <?php endif; ?>

            <!-- Affichage des erreurs de validation de création -->
            <?php if (!empty($_SESSION['erreurs'])): ?>
                <div class="alert alert-danger text-center">
                    <ul class="mb-0 list-unstyled">
                        <?php foreach ($_SESSION['erreurs'] as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php unset($_SESSION['erreurs']); ?>
            <?php endif; ?>

            <p class="text text-center">
                Formulaire permettant de créer ou de modifier des informations à propos d'un praticien
            </p>
        </div>

        <div class="row align-items-center justify-content-center">
            <div class="col-12 col-sm-8 col-lg-6 col-xl-5 col-xxl-4 py-lg-5">
                <img class="img-fluid size-img-page" src="assets/img/praticien.jpg" alt="Photo praticien">
            </div>
            <div class="col-12 col-sm-8 col-lg-6 col-xl-5 col-xxl-4 py-lg-5 py-3">
                <!-- Formulaire de sélection d'un praticien existant -->
                <form action="index.php?uc=gestionPraticiens&action=modifierPraticien" method="post" class="formulaire-recherche col-12 m-0">
                    <label class="titre-formulaire" for="praticien">Praticien disponible :</label>
                    <select required name="praticien" id="praticien" class="form-select mt-3">
                        <option value="" disabled <?= !isset($praticien) ? 'selected' : '' ?>>- Choisissez un praticien -</option>
                        <?php if (!empty($result)): ?>
                            <?php foreach ($result as $unPraticien): ?>
                                <option value="<?= $unPraticien['PRA_NUM'] ?>" <?= (isset($praticien) && $praticien['PRA_NUM'] == $unPraticien['PRA_NUM']) ? 'selected' : '' ?>>
                                    <?= $unPraticien['PRA_NUM'] ?> - <?= htmlspecialchars($unPraticien['PRA_NOM']) ?> <?= htmlspecialchars($unPraticien['PRA_PRENOM']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <input class="btn btn-info text-light valider mt-3 w-100" type="submit" value="Modifier les informations">
                </form>

                <!-- Bouton pour afficher le formulaire de création -->
                <div class="mt-3 text-center">
                    <a href="index.php?uc=gestionPraticiens&action=creerPraticien" class="btn btn-outline-info w-100">
                        Créer un nouveau praticien
                    </a>
                </div>
            </div>
        </div>

        <?php 
            $isEdition = !empty($praticien);
            $isCreation = isset($nextNum);
        ?>

        <!-- Affichage du formulaire si on modifie un praticien OU si on est en mode création -->
        <?php if ($isEdition || $isCreation): ?>
            <?php
                // Récupération des anciennes saisies en cas d'erreur ou d'annulation
                $old = $_SESSION['old'] ?? [];
                unset($_SESSION['old']);

                $actionForm = $isEdition 
                    ? 'index.php?uc=gestionPraticiens&action=validerPraticien' 
                    : 'index.php?uc=gestionPraticiens&action=validerCreerPraticien';

                $numAffiche = $isEdition ? $praticien['PRA_NUM'] : $nextNum;
                $nomVal = $isEdition ? $praticien['PRA_NOM'] : ($old['nom'] ?? '');
                $prenomVal = $isEdition ? $praticien['PRA_PRENOM'] : ($old['prenom'] ?? '');
                $adresseVal = $isEdition ? $praticien['PRA_ADRESSE'] : ($old['adresse'] ?? '');
                $cpVal = $isEdition ? $praticien['PRA_CP'] : ($old['cp'] ?? '');
                $villeVal = $isEdition ? $praticien['PRA_VILLE'] : ($old['ville'] ?? '');
                $coefVal = $isEdition ? $praticien['PRA_COEFNOTORIETE'] : ($old['coef'] ?? '');
                $coefConfVal = $isEdition ? $praticien['PRA_COEFCONFIANCE'] : ($old['coefConfiance'] ?? '');
                $typeVal = $isEdition ? $praticien['TYP_CODE'] : ($old['type'] ?? '');
                $speVal = $isEdition ? ($specialitesPraticien ?? []) : ($old['specialites'] ?? []);
                
                // Compatibilité entre $lesTypes (modification) et $types (création)
                $listeTypes = $isEdition ? ($lesTypes ?? []) : ($types ?? []);
            ?>

            <div class="row justify-content-center pb-5">
                <div class="col-12 col-lg-8">
                    <form id="formPraticien" action="<?= $actionForm ?>" method="post" class="formulaire-recherche col-12 m-0">
                        <h2 class="titre-formulaire mb-4 text-center">
                            <?= $isEdition ? 'Modification du praticien n°' . htmlspecialchars($numAffiche) : 'Création du praticien n°' . htmlspecialchars($numAffiche) ?>
                        </h2>

                        <!-- Numéro envoyé en modification ET en création -->
                        <input type="hidden" name="num" value="<?= htmlspecialchars($numAffiche) ?>">

                        <div class="row g-3">
                            <div>
                                <label class="titre-formulaire" for="nom">Nom | Prénom :</label>
                                <input required type="text" name="nom" id="nom" placeholder="Nom" class="form-control mt-2"
                                       value="<?= htmlspecialchars($nomVal) ?>">
                                <input required type="text" name="prenom" id="prenom" placeholder="Prénom" class="form-control mt-2"
                                       value="<?= htmlspecialchars($prenomVal) ?>">
                            </div>

                            <div>
                                <label class="titre-formulaire" for="adresse">Adresse | Code Postal | Ville :</label>
                                <input required type="text" name="adresse" id="adresse" placeholder="Adresse" class="form-control mt-2"
                                       value="<?= htmlspecialchars($adresseVal) ?>">
                                <input required type="text" name="cp" id="cp" maxlength="5" placeholder="Code postal (5 chiffres)" class="form-control mt-2"
                                       value="<?= htmlspecialchars($cpVal) ?>">
                                <input required type="text" name="ville" id="ville" placeholder="Ville" class="form-control mt-2"
                                       value="<?= htmlspecialchars($villeVal) ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="titre-formulaire" for="coef">Coefficient de notoriété :</label>
                                <input required type="text" name="coef" id="coef" class="form-control mt-2"
                                       value="<?= htmlspecialchars($coefVal) ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="titre-formulaire" for="coefConfiance">Coefficient de confiance :</label>
                                <input required type="text" name="coefConfiance" id="coefConfiance" class="form-control mt-2"
                                       value="<?= htmlspecialchars($coefConfVal) ?>">
                            </div>

                            <div>
                                <label class="titre-formulaire" for="type">Type de praticien :</label>
                                <select name="type" id="type" class="form-select mt-2">
                                    <option value="">- Aucun type -</option>
                                    <?php foreach ($listeTypes as $unType): ?>
                                        <option value="<?= htmlspecialchars($unType['TYP_CODE']) ?>"
                                            <?= ($typeVal == $unType['TYP_CODE']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($unType['TYP_LIBELLE']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="titre-formulaire d-block mb-2">Spécialités :</label>
                                <?php foreach ($lesSpecialites as $uneSpe): ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="specialites[]" 
                                               id="spe_<?= htmlspecialchars($uneSpe['SPE_CODE']) ?>"
                                               value="<?= htmlspecialchars($uneSpe['SPE_CODE']) ?>"
                                               <?= in_array($uneSpe['SPE_CODE'], $speVal) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="spe_<?= htmlspecialchars($uneSpe['SPE_CODE']) ?>">
                                            <?= htmlspecialchars($uneSpe['SPE_LIBELLE']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <input class="btn btn-info text-light valider mt-4 w-100" type="submit" 
                               value="<?= $isEdition ? 'Enregistrer les modifications' : 'Créer le praticien' ?>">
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>