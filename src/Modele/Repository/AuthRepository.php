<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\AuthDto;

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
}