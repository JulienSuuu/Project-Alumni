<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\AuthDto;
use WebApp\Modele\DataObject\EtatUtilisateur;

class AuthRepository
{
    /**
     * @throws \Exception
     */
    function findAuthByEmail(string $email) : AuthDto {
        $sql = 'SELECT id, email, motdepasse, roleutilisateur, etatu FROM utilisateur WHERE email = :email';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':email' => $email]);

        $row = $statement->fetch();

        if($row === false){
            throw new \Exception("$email inconnue");
        }

        return $this->create($row);
    }


    function updateState(string|int $id, EtatUtilisateur $new) {
        $sql = 'UPDATE utilisateur SET etatu = :etat WHERE id = :id';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute(["etat" => $new->value, "id" => $id]);
    }


    function create(array $data) : AuthDto
    {
        return new AuthDto(
            $data['id'],
            $data['email'],
            $data['motdepasse'],
            $data['roleutilisateur'],
            $data['etatu']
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