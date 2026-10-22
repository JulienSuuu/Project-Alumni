<?php
use WebApp\Services\UrlService;

/**
 * @var array $utilisateurs
 * @var int $pageActuelle
 * @var int $totalPages
 */
?>
<h1 class="title has-text-centered mb-5">Gestion des comptes</h1>
<body class="is-flex">
<ul id="listeUtilisateur" class="column is-fullheight">
    <?php foreach ($utilisateurs as $index =>$user): ?>
        <li class="columns has-text-weight-bold is-align-items-center is-vcentered is-size-5 mt-3">

            <?php
            $numeroLigne = (($pageActuelle - 1) * 10) +$index + 1;
            $nomUser = $user['nom'] ?? $user;
            $prenomUser = $user['prenom'];
            $roleUser = $user['roleutilisateur'];
            $loginUser = $user['id']
            ?>
            <?= $numeroLigne ?>
            <button class="button is-size-4 ml-3" onclick="voirCompte('<?= htmlspecialchars($loginUser, ENT_QUOTES) ?>')">
                <?=  htmlspecialchars($nomUser) . " ". htmlspecialchars($prenomUser, ENT_QUOTES) ?>
            </button>
        </li>
    <?php endforeach; ?>
</ul>

<div id="buttonContainer" class="columns is-fixed-bottom mt-5">
    <div id="leftButton" class="column is-left">
        <?php if ($pageActuelle > 1): ?>
            <a href="<?= UrlService::generateUrl("administrateur", "gestionUtilisateur", ["page" => $pageActuelle - 1]) ?>" class="button is-left">
                précédent
            </a>
        <?php endif; ?>
    </div>
    <div id="rightButton" class="column is-right">
        <?php if ($pageActuelle <$totalPages): ?>
            <a href="<?= UrlService::generateUrl("administrateur", "gestionUtilisateur", ["page" => $pageActuelle + 1]) ?>" class="button is-right">
                suivant
            </a>
        <?php endif; ?>
    </div>
</div>
</body>

<script>
    function voirCompte(user) {
        window.location.href = `<?= UrlService::generateUrl("hub", "utilisateurs/profil", ["id" => "__USER__"]) ?>`.replace("__USER__", encodeURIComponent(user));
    }
</script>