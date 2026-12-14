<div class="container is-max-desktop my-5">
<?php use WebApp\Modele\DataObject\enum\TypeEvenement;
use WebApp\Services\UrlService;

/**
* @var TypeEvenement[] $type
 * @var array|null $errors
 * @var array|null $departements
 */

$err = $errors ?? [];
$dep = $departements ?? [];
$isSelected=" ";
$selectedType = $oldData->type ?? '';
$selectedDepartements = $oldData->departements ?? [];
$dateMin = date("Y-m-d\TH:i");

?>


    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <div>
            <span class="tag is-info is-light has-text-weight-bold mb-2">ESPACE CREATION</span>
            <h1 class="title is-3 mb-1" style="color: #202733;">Créer un nouvel evenement</h1>
            <p class="is-size-7 text-secondary-custom">Renseignez les informations ci-dessous pour créer votre événement.</p>
        </div>
        <a href="<?= UrlService::generateUrl("hub", "evenements") ?>" class="button is-white" style="border: 1px solid #D1D5DB; color: #202733;">
            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
            <span>Retour à la liste</span>
        </a>
    </div>



    <?php require __DIR__."/../flash.php" ?>

    <?php if (!empty($err['global'])): ?>
        <div class="notification is-danger is-light mb-4">
            <?= htmlspecialchars($err['global']) ?>
        </div>
    <?php endif; ?>

    <div class="surface-card p-5">
        <form id="form" method="POST" action="<?= UrlService::generateUrl("hub", "evenements/creation") ?>">


            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Titre de l'événement <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['nom']) ? 'is-danger' : '' ?>" type="text" id="titre" name="titre" required maxlength="254" placeholder="ex : Salon des anciens de l'IUT" >
                        </div>
                        <?php if (isset($err['titre'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['titre']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="type">Type d'événement <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <div class="select is-fullwidth <?= isset($err['type']) ? 'is-danger' : '' ?>">
                                <select name="type" id="type" required>
                                    <option value="">Sélectionner un type</option>
                                    <?php foreach ($type as $typeEvenement): ?>
                                        <option value="<?= $typeEvenement->value ?>" <?= $selectedType === $typeEvenement->value ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($typeEvenement->value) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?php if (isset($err['type'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['type']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Date de début <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['dateDebut']) ? 'is-danger' : '' ?>" type="datetime-local" id="dateDebut" name="dateDebut" min="<?= $dateMin ?>" required>
                        </div>
                        <?php if (isset($err['dateDebut'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['dateDebut']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Date de fin</label>
                        <div class="control">
                            <input class="input <?= isset($err['dateFin']) ? 'is-danger' : '' ?>" type="datetime-local" id="dateFin" name="dateFin" value="">
                        </div>
                        <?php if (isset($err['dateFin'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['dateFin']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column">
                    <div class="field">
                        <label class="label" for="nom">Descriptif <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <textarea class="textarea <?= isset($err['contenu']) ? 'is-danger' : '' ?>" type="textarea" id="contenu" name="contenu" required maxlength="500" placeholder="ex : Venez profiter d'une soirée pour reprendre contact avec vos anciens camarades" value=" " rows="4"></textarea>
                        </div>
                        <?php if (isset($err['contenu'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['contenu']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="field mt-5 is-grouped is-grouped-left">

                <div class="column">
                    <div class="field">
                    <label class="label" for="departements">Département.s concerné.s <span class="has-text-danger">*</span></label>
                    <div class="control">
                        <div class="select is-multiple is-fullwidth <?= isset($err['departements']) ? 'is-danger' : '' ?>">
                            <select name="departements[]" id="departements" multiple size="3">
                                <?php foreach ($dep as $code => $dept): ?>
                                    <option value="<?= htmlspecialchars($code) ?>">
                                        <?= htmlspecialchars($dept) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                    </div>
                    </div>
                        <p class="help"> Maintenir CTLR ou Cmd pour sélectionner plusieurs départements</p>
                </div>
                    </div>
                </div>

            <div id="afficheEvenement" class="file has-name">
                <label class="file-label">
                    <input class="file-input" type="file" name="resume" />
                    <span class="file-cta">
                            <span class="file-icon">
                                <i class="fas fa-upload"></i>
                            </span>
                            <span class="file-label"> Ajouter une affiche </span>
                            </span>
                    <span class="file-name"> Aucun fichier ajouté </span>
                </label>
            </div>

            <script>
                const fileInput = document.querySelector("#afficheEvenement input[type=file]");
                fileInput.onchange = () => {
                    if (fileInput.files.length > 0) {
                        const fileName = document.querySelector("#afficheEvenement .file-name");
                        fileName.textContent = fileInput.files[0].name;
                    }
                };
            </script>

            </div>


                <div class="field mt-5 is-grouped is-grouped-right">
                    <div class="control">
                        <a href="<?= UrlService::generateUrl("hub", "evenements") ?>" class="button is-light">Annuler</a>
                    </div>
                    <div class="control">
                        <button id="btnSubmit" type="submit" class="button btn-primary-custom has-text-weight-semibold">
                            <span class="icon"><i class="fas fa-plus"></i></span>
                            <span>Créer l'événement</span>
                        </button>
                    </div>
                </div>

        </form>
    </div>
    <script type="module" src="js/buttonSubmitMain.js"></script>
</div>
