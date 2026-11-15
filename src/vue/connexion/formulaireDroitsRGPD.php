<?php

use WebApp\Services\UrlService;
require __DIR__."/../flash.php"
?>
<form id="form" action="<?= UrlService::generateUrl("rgpd", "envoyer") ?>" method="POST">    <section class="modal-card-body">
        <div class="block">
            <div class="title has-text-centered is-1">Consentements RGPD</div>

            <p>Ce site collecte certaines de vos données personnelles afin de proposer une
                meilleure expérience utilisateur. Nous n'utilisons vos données que pour les raisons
                explicitement précisées ci-dessous et ne les diffusons à aucun tiers ou partenaire. Veuillez sélectionner
                vos préférences concernant la confidentialité de vos données. </p>
            <p>Celles-ci seront conservées pour une durée
                maximum de trois ans après la dernière connexion sur le site. Vous avez également la possibilité
                de demander à supprimer ces données de votre compte.
            </p>
        </div>

        <div class="title">Communication et visibilité</div>
        <blockquote>
            Nous avons accès à toutes les informations que vous renseignez sur votre compte, en particulier votre adresse mail et
            votre numéro de téléphone pour que nous puissions vous notifier lorsque vous serez sollicité pour les différentes activités
            proposées par le PREA ou votre département ou bien lorsque vous recevrez des messages sur la plateforme.
        </blockquote>

            <div class="field">
                <label>1. J'accepte d'être contacté par les moyens suivants (recevoir des offres d'événements) :</label>
                <div class="control">
                    <div class="fixed-grid">
                        <div class="cell">
                            <label class="checkbox">
                                <input type="checkbox" name="contactMail" >
                                Par mail
                            </label>
                        </div>
                        <div class="cell">
                            <label class="checkbox">
                                <input type="checkbox" name="contactSms" >
                                Par sms
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="field">
                <label>2. Je souhaite être sollicité pour les événements suivants : </label>
                <div class="control">
                    <div class="fixed-grid">
                        <div class="cell">
                            <label class="checkbox">
                                <input type="checkbox" name="sollicitationMentorat" >
                                Mentorat
                            </label>
                        </div>
                        <div class="cell">
                            <label class="checkbox">
                                <input type="checkbox" name="sollicitationTableRonde" >
                                Table ronde
                            </label>
                        </div>
                        <div class="cell">
                            <label class="checkbox">
                                <input type="checkbox" name="sollicitationIntervention" >
                                Intervention
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="field">
                <label>3. J'accepte que soient visibles par les autres utilisateurs les informations suivantes :</label>
                <div class="control">
                    <div class="fixed-grid has-2-cols">
                        <div class="grid is-row-gap-0">
                            <div class="cell">
                                <label class="checkbox">
                                    <input type="checkbox" name="visibleNomPrenom" >
                                    Nom et prénom
                                </label>
                            </div>
                            <div class="cell">
                                <label class="checkbox">
                                    <input type="checkbox" name="visibleMail" >
                                    Mail
                                </label>
                            </div>
                            <div class="cell">
                                <label class="checkbox">
                                    <input type="checkbox" name="visibleTel" >
                                    Numéro de téléphone
                                </label>
                            </div>
                            <div class="cell">
                                <label class="checkbox">
                                    <input type="checkbox" name="visibleEntreprise" >
                                    Entreprise
                                </label>
                            </div>
                            <div class="cell">
                                <label class="checkbox">
                                    <input type="checkbox" name="visibleDepartement" >
                                    Département(s)
                                </label>
                            </div>
                            <div class="cell">
                                <label class="checkbox">
                                    <input type="checkbox" name="visibleAnneeDiplome" >
                                    Année(s) d'obtention du(des) diplôme(s)
                                </label>
                            </div>
                            <div class="cell">
                                <label class="checkbox">
                                    <input type="checkbox" name="visiblePhotoProfil" >
                                    Photo de profil
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>

    <footer class="modal-card-foot">
        <div id="btnSubmit" class="buttons">
            <button class="button is-dark" type="submit">Envoyer</button>
        </div>
    </footer>

    <script type="module" src="/js/buttonSubmitMain.js"></script>
</form>