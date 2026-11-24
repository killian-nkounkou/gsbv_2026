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
                        <option value="" disabled selected>- Choisissez un praticien -</option>
                        <?php foreach ($result as $unPraticien): ?>
                            <option value="<?= $unPraticien['PRA_NUM'] ?>">
                                <?= $unPraticien['PRA_NUM'] ?> - <?= htmlspecialchars($unPraticien['PRA_NOM']) ?> <?= htmlspecialchars($unPraticien['PRA_PRENOM']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input class="btn btn-info text-light valider mt-3 w-100" type="submit" value="Modifier les informations">
                </form>
            </div>
        </div>
    </div>
</section>