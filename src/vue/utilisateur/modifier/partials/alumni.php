<?php

use WebApp\Services\UiHelper as Ui;

/* @var \WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationAlumni $form*/

$nomDUsage = '  <div class="columns">
                <div class="column">
                <div class="field">
                <label class="label" for="nomdusage">Nom d\'usage</label>'
                . Ui::input(
                        "text",
                        "nomUsage",
                        "nomUsage",
                        "Votre nom d'usage",
                        "Lettres, espaces, apostrophes et tirets simples uniquement (ex: Jean-Luc, Jean Luc)",
                        isset($erreurs["nom d'usage"]),
                        "^[A-Za-zÀ-ÖØ-öø-ÿ]+([ '\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$",
                        $form->nomUsage ?? ""
                )
                . '
                    <?php if (isset($erreurs["nom d\'usage"])): ?>
                    <p class="help is-danger"><?= htmlspecialchars($erreurs["nom d\'usage"], ENT_QUOTES, \'UTF-8\') ?></p>
                    <?php endif; ?>
                    </div>
                   </div>
                   </div>';

$contacts = '   <div class="column"
                <div class="column">
                <div class="field">
                <label class="label" for="emailsecondaire">Adresse email secondaire</label>'
                . Ui::input(
                        "text",
                        "emailSecondaire",
                        "emailSecondaire",
                        "Votre email secondaire",
                        "Lettres, espaces, apostrophes et tirets simples uniquement (ex: Jean-Luc, Jean Luc)",
                        isset($erreurs["emailSecondaire"]),
                        "^[A-Za-zÀ-ÖØ-öø-ÿ]+([ '\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$",
                        $form->emailSecondaire ?? ""
                )
                .'
                </div>
                </div>
                <div class="column">
                <div class="field">
                <label class="label" for="lienLinkedin">Lien linkedin</label>'
                . Ui::input(
                        "text",
                        "lienLinkedin",
                        "lienLinkedin",
                        "Votre Profil linkedin",
                        "Lettres, espaces, apostrophes et tirets simples uniquement (ex: Jean-Luc, Jean Luc)",
                        isset($erreurs["lienLinkedin"]),
                        "^[A-Za-zÀ-ÖØ-öø-ÿ]+([ '\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$",
                        $form->lienLinkedin ?? ""
                )
                .'
                </div>
                </div>';
$statutPro = '<div class="columns">
                <div class="column">
                <div class="field">
                <label class="label" for="statutPro">Nom d\'usage</label>'
                . Ui::input(
                        "text",
                        "statutPro",
                        "statutPro",
                        "Votre statu professionnel",
                        "Lettres, espaces, apostrophes et tirets simples uniquement (ex: Jean-Luc, Jean Luc)",
                        isset($erreurs["statutPro"]),
                        "^[A-Za-zÀ-ÖØ-öø-ÿ]+([ '\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$",
                        $form->statutPro ?? ""
                )
                . '
                <?php if (isset($erreurs["Statut professionnel"])): ?>
                <p class="help is-danger"><?= htmlspecialchars($erreurs["nom d\'usage"], ENT_QUOTES, \'UTF-8\') ?></p>
                <?php endif; ?>
                </div>
               </div>
               </div>';


echo $nomDUsage . $contacts . $statutPro;
?>
