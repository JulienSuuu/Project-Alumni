<?php
use WebApp\Services\UrlService;
?>
<h1 class="title has-text-centered mb-5">Candidature Spontanée - Alumni IUT</h1>
<div class="box">
    <form action="<?= UrlService::generateUrl("candidature", "confirmer")?>" method="POST">        <!-- Ligne 1 : Nom et Prénom -->
        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label">Nom</label>
                    <div class="control">
                        <label>
                            <input class="input" type="text" name="nom" placeholder="Votre nom" maxlength="50" required>                        </label>
                    </div>
                </div>
            </div>
            <div class="column">
                <div class="field">
                    <label class="label">Prénom</label>
                    <div class="control">
                        <label>
                            <input class="input" type="text" name="prenom" placeholder="Votre prénom" maxlength="50" required>                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ligne 2 : Email et Date de naissance -->
        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label">Adresse email</label>
                    <div class="control has-icons-left has-icons-right">
                        <label>
                            <input class="input" type="email" name="email" placeholder="exemple@etu.umontpellier.fr" required>
                        </label>
                        <span class="icon is-small is-left">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <span class="icon is-small is-right">
                            <i class="fas fa-check"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="column">
                <div class="field">
                    <label class="label">Date de naissance</label>
                    <div class="control has-icons-left">
                        <label>
                            <input class="input" type="date" name="dateNaissance" required>
                        </label>
                        <span class="icon is-small is-left">
                            <i class="fas fa-calendar"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ligne 3 : Département et Numéro étudiant -->
        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label">Département d'origine</label>
                    <div class="control has-icons-left">
                        <div class="select is-fullwidth">
                            <label>
                                <select name="departement" id="departement" required>
                                    <option value="">Sélectionnez votre département</option>
                                    <option value="informatique">Informatique</option>
                                    <option value="gea">GEA</option>
                                    <option value="tc">TC</option>
                                </select>
                            </label>
                        </div>
                        <span class="icon is-small is-left">
                            <i class="fas fa-building"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="column">
                <div class="field">
                    <label class="label">Numéro étudiant (facultatif)</label>
                    <div class="control has-icons-left">
                        <label>
                            <input class="input" type="text" name="numEtudiant" id="numEtudiant" placeholder="Ex: 22100000" pattern="\d{8}" minlength="8" maxlength="8" title="Veuillez saisir exactement 8 chiffres">                        <span class="icon is-small is-left">
                            <i class="fas fa-id-card"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ligne 4 : Diplôme et Parcours -->
        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label">Diplôme obtenu</label>
                    <div class="control has-icons-left">
                        <div class="select is-fullwidth">
                            <label>
                                <select name="diplome" id="diplome" required>
                                    <option value="">Sélectionnez d'abord un département</option>
                                </select>
                            </label>
                        </div>
                        <span class="icon is-small is-left">
                    <i class="fas fa-graduation-cap"></i>
                </span>
                    </div>
                </div>
            </div>

            <div class="column" id="conteneurParcours" style="display: none;">
                <div class="field">
                    <label class="label">Parcours suivi</label>
                    <div class="control has-icons-left">
                        <div class="select is-fullwidth">
                            <label>
                                <select name="parcours" id="parcours">
                                    <option value="">Sélectionnez le parcours</option>
                                </select>
                            </label>
                        </div>
                        <span class="icon is-small is-left">
                    <i class="fas fa-map-signs"></i>
                </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ligne 5 : Année -->
        <div class="columns">
            <div class="column is-half">
                <div class="field">
                    <label class="label">Année d'obtention</label>
                    <div class="control has-icons-left">
                        <label>
                            <input class="input" type="number" name="anneeObtention" min="1968" max="<?= date('Y') ?>" placeholder="<?= date('Y') ?>" required>
                        </label>
                        <span class="icon is-small is-left">
                            <i class="fas fa-history"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Le bouton Envoyer -->
        <div class="field mt-5">
            <div class="control">
                <button class="button is-primary is-fullwidth" type="submit">
                    Soumettre ma demande d'inscription
                </button>
            </div>
        </div>
    </form>
    <script>
        const champNumEtudiant = document.getElementById('numEtudiant');
        if (champNumEtudiant) {
            champNumEtudiant.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }

        const departementSelect = document.getElementById('departement');
        const diplomeSelect = document.getElementById('diplome');
        const parcoursSelect = document.getElementById('parcours');
        const conteneurParcours = document.getElementById('conteneurParcours');

        const diplomesData = <?= $listeDiplomesJson ?? '{}' ?>;
        const parcoursData = <?= $listeParcoursJson ?? '{}' ?>;

        if (departementSelect && diplomeSelect && parcoursSelect && conteneurParcours) {

            departementSelect.addEventListener('change', function() {
                const depChoisi = this.value;

                diplomeSelect.innerHTML = '<option value="">Sélectionnez le diplôme</option>';
                parcoursSelect.innerHTML = '<option value="">Sélectionnez d\'abord un diplôme</option>';

                conteneurParcours.style.display = 'none';
                parcoursSelect.removeAttribute('required');

                if (diplomesData[depChoisi]) {
                    for (const [valeur, libelle] of Object.entries(diplomesData[depChoisi])) {
                        const option = document.createElement('option');
                        option.value = valeur;
                        option.textContent = libelle;
                        diplomeSelect.appendChild(option);
                    }
                } else {
                    diplomeSelect.innerHTML = '<option value="">Sélectionnez d\'abord un département</option>';
                }
            });

            diplomeSelect.addEventListener('change', function() {
                const diplomeChoisi = this.value;

                parcoursSelect.innerHTML = '<option value="">Sélectionnez le parcours</option>';

                if (parcoursData[diplomeChoisi]) {
                    conteneurParcours.style.display = 'block';
                    parcoursSelect.setAttribute('required', 'required');

                    for (const [valeur, libelle] of Object.entries(parcoursData[diplomeChoisi])) {
                        const option = document.createElement('option');
                        option.value = valeur;
                        option.textContent = libelle;
                        parcoursSelect.appendChild(option);
                    }
                } else {
                    conteneurParcours.style.display = 'none';
                    parcoursSelect.removeAttribute('required');
                }
            });
        }
    </script>
</div>