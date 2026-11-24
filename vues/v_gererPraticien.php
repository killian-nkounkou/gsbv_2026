<section class="bg-light">
    <div class="container">
        <div class="structure-hero pt-lg-5 pt-4">
            <h1 class="titre text-center">
                Formulaire de gestion des praticiens</h1>

            <?php if (!empty($_SESSION['alert'])): ?>
                <div class="alert alert-<?= $_SESSION['alert']['type'] ?> text-center">
                    <?= $_SESSION['alert']['text'] ?>
                </div>
                <?php unset($_SESSION['alert']); ?>
            <?php endif; ?>

            <p class="text text-center">
                Formulaire permettant de modifier des informations à propos d'un praticien en particulier
            </p>
        </div>

        <div class="row align-items-center justify-content-center">
            <div class="col-12 col-sm-8 col-lg-6 col-xl-5 col-xxl-4 py-lg-5">
                <img class="img-fluid size-img-page" src="assets/img/praticien.jpg" alt="Photo praticien">
            </div>
            <div class="col-12 col-sm-8 col-lg-6 col-xl-5 col-xxl-4 py-lg-5 py-3">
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
            </div>
        </div>

        <?php if (!empty($praticien)): ?>
            <div class="row justify-content-center pb-5">
                <div class="col-12 col-lg-8">
                    <form action="index.php?uc=gestionPraticiens&action=validerPraticien" method="post" class="formulaire-recherche col-12 m-0">
                        <h2 class="titre-formulaire mb-4 text-center">
                            Modification du praticien n°<?= htmlspecialchars($praticien['PRA_NUM']) ?>
                        </h2>

                        <!-- Numéro du praticien caché pour l'envoi vers validerPraticien -->
                        <input type="hidden" name="num" value="<?= htmlspecialchars($praticien['PRA_NUM']) ?>">
                        <div class="row g-3">
                            
                            <div>
                                <label class="titre-formulaire" for="nom">Nom | Prénom :</label>
                                <input required type="text" name="nom" id="nom" class="form-control mt-2"
                                       value="<?= htmlspecialchars($praticien['PRA_NOM']) ?>">
                                <input required type="text" name="prenom" id="prenom" class="form-control mt-2"
                                       value="<?= htmlspecialchars($praticien['PRA_PRENOM']) ?>">
                            </div>

                            <div>
                                <label class="titre-formulaire" for="adresse"> Adresse | Code Postal | Ville :</label>
                                <input required type="text" name="adresse" id="adresse" class="form-control mt-2"
                                       value="<?= htmlspecialchars($praticien['PRA_ADRESSE']) ?>">
                                <input required type="text" name="cp" id="cp" maxlength="5" class="form-control mt-2"
                                       value="<?= htmlspecialchars($praticien['PRA_CP']) ?>">
                                <input required type="text" name="ville" id="ville" class="form-control mt-2"
                                       value="<?= htmlspecialchars($praticien['PRA_VILLE']) ?>">
                            </div>

                            <div>
                                <label class="titre-formulaire" for="coef">Coefficient de notoriété :</label>
                                <input required type="text" name="coef" id="coef" class="form-control mt-2"
                                       value="<?= htmlspecialchars($praticien['PRA_COEFNOTORIETE']) ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="titre-formulaire" for="coefConfiance">Coefficient de confiance :</label>
                                <input required type="text" name="coefConfiance" id="coefConfiance" class="form-control mt-2"
                                       value="<?= htmlspecialchars($praticien['PRA_COEFCONFIANCE']) ?>">
                            </div>

                            <div>
                                <label class="titre-formulaire" for="type">Type de praticien :</label>
                                <select name="type" id="type" class="form-select mt-2">
                                    <option value="">- Aucun type -</option>
                                    <?php foreach ($lesTypes as $unType): ?>
                                        <option value="<?= htmlspecialchars($unType['TYP_CODE']) ?>"
                                            <?= ($praticien['TYP_CODE'] == $unType['TYP_CODE']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($unType['TYP_LIBELLE']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="titre-formulaire d-block mb-2">Spécialités :</label>
                                <?php foreach ($lesSpecialites as $uneSpe): ?>
                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" name="specialites[]" id="spe_<?= htmlspecialchars($uneSpe['SPE_CODE']) ?>"
                                               value="<?= htmlspecialchars($uneSpe['SPE_CODE']) ?>"
                                               <?= in_array($uneSpe['SPE_CODE'], $specialitesPraticien) ? 'checked' : '' ?>>
                                            <?= htmlspecialchars($uneSpe['SPE_LIBELLE']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <input class="btn btn-info text-light valider mt-4 w-100" type="submit" value="Enregistrer les modifications">
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>