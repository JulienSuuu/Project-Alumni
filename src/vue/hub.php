<!-- Modale bloquante pour les utilisateurs INVITE -->
/<?php
?>
<div class="modal <?= (isset($afficherModalPremiereConnexion) && $afficherModalPremiereConnexion) ? 'is-active' : '' ?>">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">Configuration initiale de votre compte</p>
        </header>
        <section class="modal-card-body">

            <?php if (isset($aRempliRgpd) && !$aRempliRgpd): ?>
                <div class="box">
                    <h2 class="title is-5">2. Consentements RGPD</h2>

                    <?php require __DIR__ . "/connexion/formulaireDroitsRGPD.php"; ?>
                </div>
            <?php endif; ?>

        </section>
    </div>
</div>