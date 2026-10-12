<?php
$login = $_GET['login'];
?>
<h1 class="title has-text-centered mb-5">Fiche de <?php echo($login)?></h1>
<div class="box">
    <h2 class="card-header-title is-size-5 has-text-weight-bold">Login:</h2>
    <p><?php echo($login)?></p>

    <p><br>Là il faudra mettre les autres champs mais faut attendre la bdd</p>
    <button class="button has-text-danger has-background-danger-light" id="boutonDeSuppression" onclick="modal.showModal()">supprimer profile <img class="is-size-1" src="images/poubelleIcone.png"/></button>
    <dialog id="modal" >
        <div>Est tu sur de vouloir supprimer?</div>
        <button class="button" onclick="modal.close()">Oui</button>
        <button class="button is-link" onclick="modal.close()">Non</button>
    </dialog>
</div>
<style>
    dialog {
        border: none;
        border-radius: 12px;
        padding: 1.5rem;
    }
</style>