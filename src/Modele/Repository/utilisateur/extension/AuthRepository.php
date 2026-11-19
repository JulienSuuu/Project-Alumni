<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use WebApp\Attributes\component\Repository;
use WebApp\Lib\MotDePasse;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

/**
 * Classe utilitaire sur la table utilisateur portant sur l'authentification et la gestion de l'état
 */
#[Repository]
class AuthRepository
{
    /**
     *<p>Récupère via l'adresse mail les données nécessaire d'un utilisateur pour se connecter à l'application </p>
     *
     * @param string $email l'email de la personne à chercher
     * @return AuthDto
     * @throws \Exception seulement si l'utilisateur et donc l'email est inconnue
     */
    function findAuthByEmail(string $email) : AuthDto {
        $sql = 'SELECT id, email, motdepasse, roleutilisateur, etatu, derniereconnexion FROM utilisateur WHERE email = :email';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':email' => $email]);

        $row = $statement->fetch();

        if($row === false){
            throw new \Exception("$email inconnue");
        }

        return $this->create($row);
    }

    /**
     * <p>Met à jour la dernière connexion de l'utilisateur à ce jour</p>
     *
     * @param int|string $id l'id de l'utilisateur
     * @throws \PDOException
     * @return void
     */
    function updateDerniereConnexion(int|string $id){
        $sql = 'UPDATE utilisateur SET derniereconnexion = :newDate WHERE id = :id';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':newDate' => date('Y-m-d H:i:s'), ':id' => $id]);
    }

    /**
     * <p>Met à jour l'état de l'utilisateur</p>
     *
     * @param int|string $id l'id de l'utilisateur
     * @param EtatUtilisateur $state le nouvelle état
     * @return void
     * @throws \PDOException
     */
    function updateState(int|string $id, EtatUtilisateur $state){
        $sql = 'UPDATE utilisateur SET etatu = :statut WHERE id = :id';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':statut' => $state->value, ':id' => $id]);
    }

    /**
     * @param array $data les datas de la data base récupérées
     * @return AuthDto
     */
    function create(array $data) : AuthDto
    {
        return new AuthDto(
            $data['id'],
            $data['email'],
            $data['motdepasse'],
            $data['roleutilisateur'],
            $data['etatu'],
            $data['derniereconnexion']
        );
    }

    /**
     * <p>Met à jour le mot de passe de l'utilisateur</p>
     * @param String $id l'id de l'utilisateur
     * @param string $newMDP le nouveau mot de passe haché {@see MotDePasse::genereMDP()} et poivré
     * @return void
     */
    public function mettreAJourMDP(String $id, string $newMDP){
        $sql="UPDATE utilisateur SET motdepasse = :mdp WHERE id = :id";
        $pdoStatement=ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = array(
            ':mdp'=>$newMDP,
            "id" => $id
            );
        $pdoStatement->execute($values);
    }
}