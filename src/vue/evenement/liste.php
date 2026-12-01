<?php

use WebApp\HTML\View;
use WebApp\Services\UrlService;
use WebApp\HTML\UiHelper as UI;

/**

 * @var View $view

 */

?>

//A ajouter dans le putain de code d'affichage des evenements comme dans utilisateur/liste.php

<div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <h1 class="title is-3 mb-0" style="color: #202733;">Gestion des publications</h1>
        <div class="is-flex" style="gap: 10px;">

            <?= Ui::buttonLink(
                label : "Nouvel evenement",
                url : UrlService::generateUrl("admin", "evenements/creation"),
                color : '',
                faIcon : "fas fa-plus",
                extraClasses : "btn-primary-custom has-text-weight-semibold"
            )?>

        </div>
    </div>