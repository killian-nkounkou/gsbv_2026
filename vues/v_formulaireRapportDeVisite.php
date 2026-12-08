

<section class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-md-center">
            <div class="col-md-auto background-error">
                <h1 class="h2 semi-bold-600 title-error">Rapport de visite </h1>
                <section class="row justify-content-left">
                    <p>Numéro du rapport : <?php //echo $nbRapport ?> </p>
                    <p>Matricule du collaborateur : <?php echo $matricule; ?> </p>
                    <p>Praticien concerné<span class="rouge">*</span> : 
                        <select required name="praticien" class="form-select mt-3">

                        <!-- Liste déroulante permettant de récupérer les praticiens -->
                        <option value class="text-center">- Choisissez le praticien concerné -</option>
                        <?php

                        // Liste les noms et prénoms des différents praticiens en liste déroulante
                        foreach ($result as $key) {
                            echo '<option value="' . $key['PRA_NUM'] . '" class="form-control">' . $key['PRA_NOM'] . '  '.$key['PRA_PRENOM'] . '</option>';
                        }
                        ?>
                        </select> 
                    </p>
                    <p>Remplaçant : 
                        <select required name="praticien" class="form-select mt-3">

                        <!-- Liste déroulante permettant de récupérer les praticiens -->
                        <option value class="text-center">- Choisissez le praticien remplaçant -</option>
                        <?php

                        // Liste les noms et prénoms des différents praticiens en liste déroulante
                        foreach ($result as $key) {
                            echo '<option value="' . $key['PRA_NUM'] . '" class="form-control">' . $key['PRA_NOM'] . '  ' .$key['PRA_PRENOM'] . '</option>';
                        }
                        ?>
                        </select>
                    </p>
                    <p>Date de saisie<span class="rouge">*</span> : </p>
                    <p>Bilan du rapport<span class="rouge">*</span> : <textarea name="bilan" id="bilan"></textarea> </p>
                
                    <p>Date de visite<span class="rouge">*</span> : </p>
                    <p>Motif<span class="rouge">*</span> : 
                        <select required name="motif" class="form-select mt-3">

                        <!-- Liste déroulante permettant de récupérer les motifs -->
                        <option value class="text-center">- Choisissez le motif a présenté -</option>
                        <?php

                        // Liste les codes et les description des différents motifs en liste déroulante
                        foreach ($motif as $key) {
                            echo '<option value="' . $key['MOT_CODE'] . '" class="form-control">' . $key['MOT_LIBELLE'] . '</option>';
                        }
                        ?>
                        </select>
                    </p>
                    <p>1er médicament présenté : 
                        <select required name="medicament" class="form-select mt-3">

                        <!-- Liste déroulante permettant de récupérer les médicaments -->
                        <option value class="text-center">- Choisissez le médicament présenté -</option>
                        <?php

                        // Liste les codes dépôt légal et les noms commerciaux des différents médicaments en liste déroulante
                        foreach ($medic as $key) {
                            echo '<option value="' . $key['MED_DEPOTLEGAL'] . '" class="form-control">' . $key['MED_DEPOTLEGAL'] . ' - ' . $key['MED_NOMCOMMERCIAL'] . '</option>';
                        }
                        ?>
                        </select>
                    </p>
                    <p>2ème médicament présenté : 
                        <select required name="medicament" class="form-select mt-3">

                        <!-- Liste déroulante permettant de récupérer les médicaments -->
                        <option value class="text-center">- Choisissez le médicament présenté -</option>
                        <?php

                        // Liste les codes dépôt légal et les noms commerciaux des différents médicaments en liste déroulante
                        foreach ($medic as $key) {
                            echo '<option value="' . $key['MED_DEPOTLEGAL'] . '" class="form-control">' . $key['MED_DEPOTLEGAL'] . ' - ' . $key['MED_NOMCOMMERCIAL'] . '</option>';
                        }
                        ?>
                        </select>
                    </p>
                </section>

                <a class="btn rounded-pill btn-outline-dark px-4 me-4 dark-300" href="index.php?uc=rapportdevisite&action=rechercherrapport">Valider</a>
            </div>
        </div>
        
    </div>
</section>









<?php /*echo htmlspecialchars($matricule['RAP_NUM']) */?>