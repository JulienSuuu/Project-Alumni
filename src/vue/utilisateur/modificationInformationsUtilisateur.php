<?php

use WebApp\Services\UrlService;

$dateMax = date('Y-m-d');
$dateMin = date('Y-m-d', strtotime('-100 years'));
$anneeCourante = date('Y');
?>

<h1 class="title has-text-centered mb-5">Modifications des informations - Utilisateur</h1>

<?php if (!empty($erreurs['global'])): ?>
    <div class="notification is-danger is-light">
        <?= htmlspecialchars($erreurs['global'], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="box">
    <form action="<?= UrlService::generateUrl("modification", "modifierprofil") ?>" method="POST">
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
            <div class="column">
                <div class="field">
                    <label class="label" for="nomdusage">Nom d'usage</label>
                    <div class="control">
                        <input class="input <?= isset($erreurs["nom d'usage"]) ? 'is-danger' : '' ?>" type="text" id="nomdusage"
                               name="nomdusage" placeholder="Votre nom d'usage" maxlength="50"
                               pattern="^[A-Za-zÀ-ÖØ-öø-ÿ]+([ '\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$"
                               title="Lettres, espaces, apostrophes et tirets simples uniquement (ex: Jean-Luc, Jean Luc)"
                               value="<?= htmlspecialchars($anciennesValeurs["nom d'usage"] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required></div>
                    <?php if (isset($erreurs["nom d'usage"])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs["nom d'usage"], ENT_QUOTES, 'UTF-8') ?></p>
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
                    <label class="label" for="tel">Numéro de téléphone</label>
                    <div class="control has-icons-left">
                        <input class="input <?= isset($erreurs['Numero de Telephone']) ? 'is-danger' : '' ?>" type="tel" id="tel"
                               name="telephone" placeholder="0765432109" maxlength="254"
                               value="<?= htmlspecialchars($anciennesValeurs['Numero de Telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required>
                        <span class="icon is-small is-left">
                            <i class="fas fa-phone"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['Numero de Telephone'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['Numero de Telephone'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="columns">
            <div class="column">
                <div class="field">
                    <label class="label" for="emailsecondaire">Adresse email secondaire</label>
                    <div class="control has-icons-left">
                        <input class="input <?= isset($erreurs['Email secondaire']) ? 'is-danger' : '' ?>" type="emailsecondaire" id="emailsecondaire"
                               name="emailsecondaire" placeholder="exemple@etu.umontpellier.fr" maxlength="254"
                               value="<?= htmlspecialchars($anciennesValeurs['Email secondaire'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required>
                        <span class="icon is-small is-left">
                            <i class="fas fa-envelope"></i>
                        </span>
                    </div>
                    <?php if (isset($erreurs['Email secondaire'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($erreurs['Email secondaire'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="field mt-5">
            <div class="control">
                <button id="btnSubmit" class="button is-primary is-fullwidth" type="submit">
                    Modifier les informations
                </button>
            </div>
        </div>
    </form>
</div>