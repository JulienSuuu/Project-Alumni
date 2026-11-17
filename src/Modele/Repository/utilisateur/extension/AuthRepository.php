<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

#[Repository]
class AuthRepository
{
    /**
     * @throws \Exception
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
     * @param int|string $id
     * @throws \PDOException
     * @return void
     */
    function updateDerniereConnexion(int|string $id){
        $sql = 'UPDATE utilisateur SET derniereconnexion = :newDate WHERE id = :id';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':newDate' => date('Y-m-d H:i:s'), ':id' => $id]);
    }

    function updateState(int|string $id, EtatUtilisateur $state){
        $sql = 'UPDATE utilisateur SET etatu = :statut WHERE id = :id';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':statut' => $state->value, ':id' => $id]);
    }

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