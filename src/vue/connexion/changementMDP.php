<?php
use WebApp\Services\UrlService;
?>
<div class="box">
    <form action="<?= UrlService::generateUrl("connexion", "changementMDP") ?>" method="POST">

        <div class = "field">
            <label class="label" for="nouveauMotDePasse">nouveau mot de passe</label>
            <input class="input" id="nouveauMotDePasse" name="nouveauMotDePasse"> <input>
        </div>

        <div class = "field">
            <label class="label" for="confirmation">Confirmation</label>
            <input class="input" id="confirmation" name="nouveauMotDePasse"> <input>
        </div>

        <div class="control">
            <button class="button is-primary is-fullwidth" type="submit">
                Changer de mot de passe
            </button>
        </div>
    </form>
</div>

<script>
function changerMotDePasse(){
    let textNouveauMDP = document.getElementById("nouveauMotDePasse").value;
    let textConfirmation = document.getElementById("confirmation").value;
    if(textConfirmation!==textNouveauMDP){
        let textErreur = document.createElement("div");
        textErreur.textContent = "Les mots de passe ne correspondent pas.";
    }
}
</script>