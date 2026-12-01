<?php use WebApp\Services\UrlService; ?>
<style>
body {
    background-color: #F3F4F6;
        color: #202733;
    }
    .container.is-max-desktop {
    max-width: 900px;
    }
    .surface-card {
    background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .btn-primary-custom {
    background-color: #3182CE;
        color: #FFFFFF;
        border: none;
    }
    .btn-primary-custom:hover {
    background-color: #2B6CB0;
        color: #FFFFFF;
    }
    .role-specific-container {
    background-color: #F9FAFB;
        border-radius: 6px;
        border: 1px solid #E5E7EB;
        border-left-width: 4px;
    }
</style>


<div class="container is-max-desktop my-5">
    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <div>
            <span class="tag is-info is-light has-text-weight-bold mb-2">ESPACE CREATION</span>
            <h1 class="title is-3 mb-1" style="color: #202733;">Créer un nouvel evenement</h1>
            <p class="is-size-7 text-secondary-custom">Renseignez les informations ci-dessous pour créer votre événement.</p>
        </div>
        <a href="<?= UrlService::generateUrl("admin", "evenements") ?>" class="button is-white" style="border: 1px solid #D1D5DB; color: #202733;">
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
        <form id="form" method="POST" action="<?= UrlService::generateUrl("admin", "evenements/creation") ?>">


            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Titre de l'événement <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['nom']) ? 'is-danger' : '' ?>" type="text" id="titre" name="titre" required maxlength="254" placeholder="ex : Salon des anciens de l'IUT" value=" ">
                        </div>
                        <?php if (isset($err['titre'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['titre']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Descriptif <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['contenu']) ? 'is-danger' : '' ?>" type="text" id="contenu" name="contenu" required maxlength="500" placeholder="ex : Venez profiter d'une soirée pour reprendre contact avec vos anciens camarades" value=" ">
                        </div>
                        <?php if (isset($err['contenu'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['contenu']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Date de début <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['dateDebut']) ? 'is-danger' : '' ?>" type="date" id="dateDebut" name="dateDebut" value=" ">
                        </div>
                        <?php if (isset($err['dateDebut'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['dateDebut']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Date de fin <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['dateValidite']) ? 'is-danger' : '' ?>" type="date" id="dateValidite" name="dateValidite" value=" ">
                        </div>
                        <?php if (isset($err['dateValidite'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['dateValidite']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>


                <div class="field mt-5 is-grouped is-grouped-right">
                    <div class="control">
                        <a href="<?= UrlService::generateUrl("admin", "evenements") ?>" class="button is-light">Annuler</a>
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
