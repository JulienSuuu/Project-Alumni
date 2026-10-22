<?php

use WebApp\Services\UrlService;

$dateMax = date('Y-m-d');
$dateMin = date('Y-m-d', strtotime('-100 years'));
$anneeCourante = date('Y');
?>

<h1 class="title has-text-centered mb-5">Candidature Spontanée - Alumni IUT</h1>

<?php if (!empty($erreurs['global'])): ?>
    <div class="notification is-danger is-light">
        <?= htmlspecialchars($erreurs['global'], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="box">
    <form action="<?= UrlService::generateUrl("candidature", "confirmer") ?>" method="POST">
        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label" for="nom">Nom</label>
                    <div class="control">
                        <input class="input <?= isset($erreurs['nom']) ? 'is-danger' : '' ?>" type="text" id="nom"
                               name="nom" placeholder="Votre nom" maxlength="50"
                               pattern="^[A-Za-zÀ-ÖØ-öø-ÿ]+([ '\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$"
                               title="Lettres, espaces, apostrophes et tirets simples uniquement (ex: Dupont, De Smet, D'Onofrio)"
                               value="<?= htmlspecialchars($anciennesValeurs['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required></div>
                    <?php if (isset($erreurs['nom'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['nom'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="column">
                <div class="field">
                    <label class="label" for="prenom">Prénom</label>
                    <div class="control">
                        <input class="input <?= isset($erreurs['prenom']) ? 'is-danger' : '' ?>" type="text" id="prenom"
                               name="prenom" placeholder="Votre prénom" maxlength="50"
                               pattern="^[A-Za-zÀ-ÖØ-öø-ÿ]+([ '\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$"
                               title="Lettres, espaces, apostrophes et tirets simples uniquement (ex: Jean-Luc, Jean Luc)"
                               value="<?= htmlspecialchars($anciennesValeurs['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required></div>
                    <?php if (isset($erreurs['prenom'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['prenom'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label" for="email">Adresse email</label>
                    <div class="control has-icons-left">
                        <input class="input <?= isset($erreurs['email']) ? 'is-danger' : '' ?>" type="email" id="email"
                               name="email" placeholder="exemple@etu.umontpellier.fr" maxlength="254"
                               value="<?= htmlspecialchars($anciennesValeurs['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required>
                        <span class="icon is-small is-left">
                            <i class="fas fa-envelope"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['email'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="column">
                <div class="field">
                    <label class="label" for="dateNaissance">Date de naissance</label>
                    <div class="control has-icons-left">
                        <input class="input <?= isset($erreurs['dateNaissance']) ? 'is-danger' : '' ?>" type="date"
                               id="dateNaissance" name="dateNaissance" min="<?= $dateMin ?>" max="<?= $dateMax ?>"
                               value="<?= htmlspecialchars($anciennesValeurs['dateNaissance'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required>
                        <span class="icon is-small is-left">
                            <i class="fas fa-calendar"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['dateNaissance'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['dateNaissance'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label" for="departement">Département d'origine</label>
                    <div class="control has-icons-left">
                        <div class="select is-fullwidth <?= isset($erreurs['departement']) ? 'is-danger' : '' ?>">
                            <select name="departement" id="departement" required>
                                <option value="">Sélectionnez votre département</option>
                                <option value="informatique" <?= (($anciennesValeurs['departement'] ?? '') === 'informatique') ? 'selected' : '' ?>>
                                    Informatique
                                </option>
                                <option value="gea" <?= (($anciennesValeurs['departement'] ?? '') === 'gea') ? 'selected' : '' ?>>
                                    GEA
                                </option>
                                <option value="tc" <?= (($anciennesValeurs['departement'] ?? '') === 'tc') ? 'selected' : '' ?>>
                                    TC
                                </option>
                            </select>
                        </div>
                        <span class="icon is-small is-left">
                            <i class="fas fa-building"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['departement'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['departement'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="column">
                <div class="field">
                    <label class="label" for="numEtudiant">Numéro étudiant (facultatif)</label>
                    <div class="control has-icons-left">
                        <input class="input <?= isset($erreurs['numEtudiant']) ? 'is-danger' : '' ?>" type="text"
                               name="numEtudiant" id="numEtudiant" placeholder="Ex: 22100000" pattern="\d{8}"
                               minlength="8" maxlength="8" title="Veuillez saisir exactement 8 chiffres"
                               value="<?= htmlspecialchars($anciennesValeurs['numEtudiant'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <span class="icon is-small is-left">
                            <i class="fas fa-id-card"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['numEtudiant'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['numEtudiant'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label" for="diplome">Diplôme obtenu</label>
                    <div class="control has-icons-left">
                        <div class="select is-fullwidth <?= isset($erreurs['diplome']) ? 'is-danger' : '' ?>">
                            <select name="diplome" id="diplome" required>
                                <option value="">Sélectionnez d'abord un département</option>
                            </select>
                        </div>
                        <span class="icon is-small is-left">
                            <i class="fas fa-graduation-cap"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['diplome'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['diplome'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="column" id="conteneurParcours" style="display: none;">
                <div class="field">
                    <label class="label" for="parcours">Parcours suivi</label>
                    <div class="control has-icons-left">
                        <div class="select is-fullwidth <?= isset($erreurs['parcours']) ? 'is-danger' : '' ?>">
                            <select name="parcours" id="parcours">
                                <option value="">Sélectionnez le parcours</option>
                            </select>
                        </div>
                        <span class="icon is-small is-left">
                            <i class="fas fa-map-signs"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['parcours'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['parcours'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="columns">
            <div class="column is-half">
                <div class="field">
                    <label class="label" for="anneeObtention">Année d'obtention</label>
                    <div class="control has-icons-left">
                        <input class="input <?= isset($erreurs['anneeObtention']) ? 'is-danger' : '' ?>" type="number"
                               id="anneeObtention" name="anneeObtention" min="1968" max="<?= $anneeCourante ?>"
                               placeholder="<?= $anneeCourante ?>"
                               value="<?= htmlspecialchars($anciennesValeurs['anneeObtention'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required>
                        <span class="icon is-small is-left">
                            <i class="fas fa-history"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['anneeObtention'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['anneeObtention'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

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
            champNumEtudiant.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }

        const departementSelect = document.getElementById('departement');
        const diplomeSelect = document.getElementById('diplome');
        const parcoursSelect = document.getElementById('parcours');
        const conteneurParcours = document.getElementById('conteneurParcours');

        const diplomesData = <?= $listeDiplomesJson ?? '{}' ?>;
        const parcoursData = <?= $listeParcoursJson ?? '{}' ?>;
        const ancienDiplome = <?= json_encode($anciennesValeurs['diplome'] ?? '') ?>;
        const ancienParcours = <?= json_encode($anciennesValeurs['parcours'] ?? '') ?>;

        function chargerDiplomes(depChoisi, diplomeASelectionner = '') {
            diplomeSelect.innerHTML = '<option value="">Sélectionnez le diplôme</option>';
            parcoursSelect.innerHTML = '<option value="">Sélectionnez d\'abord un diplôme</option>';
            conteneurParcours.style.display = 'none';
            parcoursSelect.removeAttribute('required');

            if (diplomesData[depChoisi]) {
                for (const [valeur, libelle] of Object.entries(diplomesData[depChoisi])) {
                    const option = document.createElement('option');
                    option.value = valeur;
                    option.textContent = libelle;
                    if (valeur === diplomeASelectionner) {
                        option.selected = true;
                    }
                    diplomeSelect.appendChild(option);
                }
            } else {
                diplomeSelect.innerHTML = '<option value="">Sélectionnez d\'abord un département</option>';
            }
        }

        function chargerParcours(diplomeChoisi, parcoursASelectionner = '') {
            parcoursSelect.innerHTML = '<option value="">Sélectionnez le parcours</option>';
            if (parcoursData[diplomeChoisi]) {
                conteneurParcours.style.display = 'block';
                parcoursSelect.setAttribute('required', 'required');
                for (const [valeur, libelle] of Object.entries(parcoursData[diplomeChoisi])) {
                    const option = document.createElement('option');
                    option.value = valeur;
                    option.textContent = libelle;
                    if (valeur === parcoursASelectionner) {
                        option.selected = true;
                    }
                    parcoursSelect.appendChild(option);
                }
            } else {
                conteneurParcours.style.display = 'none';
                parcoursSelect.removeAttribute('required');
            }
        }

        if (departementSelect && diplomeSelect && parcoursSelect && conteneurParcours) {
            departementSelect.addEventListener('change', function () {
                chargerDiplomes(this.value);
            });

            diplomeSelect.addEventListener('change', function () {
                chargerParcours(this.value);
            });

            if (departementSelect.value) {
                chargerDiplomes(departementSelect.value, ancienDiplome);
                if (ancienDiplome) {
                    chargerParcours(ancienDiplome, ancienParcours);
                }
            }
        }
    </script>
</div>