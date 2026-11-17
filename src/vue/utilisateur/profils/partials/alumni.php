<?php

use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Services\UiHelper as Ui;

/** @var Alumni $alumni */

$parcoursHtml = '<div class="columns is-multiline">'
    . Ui::field('Numéro étudiant', $alumni->getNumEtudiant())
    . Ui::field('Statut professionnel', $alumni->getStatutActuel())
    . Ui::field('Date de naissance', $alumni->getDateNaissance()?->format('d/m/Y'), 'is-half', 'Non renseignée')
    . Ui::field('Email secondaire', $alumni->getEmailSecondaire())
    . Ui::linkField('Profil LinkedIn', $alumni->getLienLinkedin(), 'Voir le profil LinkedIn', 'fab fa-linkedin')
    . '</div>';

$disposHtml = '<div class="columns is-multiline">'
    . Ui::booleanItem('Mentorat auprès des étudiants', $alumni->isDispoMentorat())
    . Ui::booleanItem('Témoignages et conférences', $alumni->isDispoTemoignage())
    . Ui::booleanItem('Participation à des jurys', $alumni->isDispoJury())
    . Ui::booleanItem('Recrutement de stagiaires / alternants', $alumni->isDispoRecrutement())
    . '</div>';
?>

<?= Ui::box('Parcours & Informations Alumni', 'fas fa-user-graduate', 'has-text-info', $parcoursHtml) ?>
<?= Ui::box('Engagements & Disponibilités', 'fas fa-handshake', 'has-text-warning', $disposHtml) ?>
