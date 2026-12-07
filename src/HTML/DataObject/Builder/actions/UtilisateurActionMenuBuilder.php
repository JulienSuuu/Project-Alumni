<?php

namespace WebApp\HTML\DataObject\Builder\actions;

use WebApp\HTML\DataObject\ActionMenuConfig;
use WebApp\HTML\DataObject\Builder\ConfirmDialogBuilder;
use WebApp\HTML\DataObject\ConfirmDialogConfig;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\enum\base\Access;
use WebApp\Services\UrlService;

/**
 * @template-extends ActionMenuBuilder<UtilisateurActionMenuBuilder>
 */
class UtilisateurActionMenuBuilder extends ActionMenuBuilder
{

    /**
     * @return UtilisateurActionMenuBuilder
     */
    public static function create(): UtilisateurActionMenuBuilder {
        return new self();
    }

    public static function forUtilisateur(UtilisateurData $utilisateur, string $modalDeleteId): ActionMenuConfig
    {
        $builder = UtilisateurActionMenuBuilder::create();

        if ($utilisateur->canToggleSuspension()) {
            $estSuspendu = $utilisateur->isSuspendu();
            $action = $estSuspendu ? 'reactiver' : 'suspendre';

            $builder->addLink(
                label: $estSuspendu ? 'Réactiver' : 'Suspendre',
                icon: $estSuspendu ? 'fas fa-user-check' : 'fas fa-user-slash',
                url: UrlService::generateUrl('administrateur', 'utilisateur/' . $action, ['id' => $utilisateur->getId()]),
                askedToBeArchived: false,
                extraClasses: ($estSuspendu ? 'is-success' : 'is-warning') . ' is-light'
            );
        }

        if ($utilisateur->canBeArchived()) {
            $builder->addLink(
                label: 'Archiver',
                icon: 'fas fa-archive',
                url: UrlService::generateUrl('administrateur', 'utilisateur/archiver', ['id' => $utilisateur->getId()]),
                askedToBeArchived: $utilisateur->askedToBeArchived()
            );
        }

        return $builder
            ->addModalTrigger(
                label: 'Supprimer',
                icon: 'fas fa-trash',
                modalId: $modalDeleteId
            )
            ->build();
    }

    public static function deleteDialogForUtilisateur(UtilisateurData $utilisateur, string $modalDeleteId): ConfirmDialogConfig
    {
        $identite = sprintf(
            '%s %s (%s) ?',
            $utilisateur->getPrenom(),
            $utilisateur->getNom(),
            $utilisateur->getEmail()
        );

        return ConfirmDialogBuilder::create($modalDeleteId)
            ->withTitle('Confirmer la suppression')
            ->withContent(
                message: 'Êtes-vous sûr de vouloir supprimer définitivement le compte de :',
                subject: $identite
            )
            ->withWarning("Cette action est irréversible et enverra un e-mail de notification à l'utilisateur concerné.")
            ->withPostAction(
                actionUrl: UrlService::generateUrl('admin', 'utilisateurs/suppression'),
                hiddenInputs: ['id' => $utilisateur->getId()]
            )
            ->withButtons(confirmLabel: 'Oui, supprimer')
            ->build();
    }

    /**
     * @return UtilisateurActionMenuBuilder
     */
    public function self(): ActionMenuBuilder
    {
        return $this;
    }
}