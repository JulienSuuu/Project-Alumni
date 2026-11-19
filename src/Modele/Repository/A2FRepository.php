<?php

namespace WebApp\Modele\Repository;

use WebApp\Modele\DataObject\entity\A2FDto;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\Repository;

/**
 * Repository portant sur la table a2f_tokens (facteur à double authentification)
 * @template-extends Repository<A2FDto>*/
#[\WebApp\Attributes\component\Repository]
class A2FRepository extends Repository
{
    /**
     * <p>Cherche l'a2f selon l'id de l'utilisateur et le cookie de son navigateur</p>
     * @param string $utilisateurId l'utilisateur
     * @param string $appareil le token enregistré dans le cookie
     * @return A2FDto
     * @throws \Exception
     */
    public function findByUserIdAndDevice(string $utilisateurId, string $appareil ) : A2FDto{
        $sql = "Select * FROM {$this->getEntityName()} WHERE utilisateurid = :utilisateurId AND appareilinfo = :appareil";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $req = $pdo->prepare($sql);
        $req->execute(array('utilisateurId' => $utilisateurId, 'appareil' => $appareil));

        $resultat = $req->fetch(\PDO::FETCH_ASSOC);
        if($resultat === false){
            throw new \Exception("aucune a2f n'a été enregistré à cette appareil");
        }

        return $this->create($resultat);
    }

    /**
     * @param array $data
     * @return A2FDto
     */
    protected function create(array $data): Entity
    {
        return new A2FDto(
            $data['id'],
            $data['utilisateurid'],
            $data['appareilinfo'],
            $data['expireat']
        );
    }

    protected function getEntityName(): string
    {
        return "a2f_tokens";
    }

    protected function getPrimaryKeyName(): string
    {
        return "id";
    }

    protected function getColumns(): array
    {
        return ['id', 'utilisateurid', 'appareilinfo', 'expireat'];
    }

    protected function getMutableColumns(): array
    {
        return [];
    }

    /**
     * @param A2FDto $entity
     * @return int|string
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->id;
    }

    /**
     * @param A2FDto $entity
     * @return array
     */
    protected function formatData(Entity $entity): array
    {
        return [
            "id" => $entity->id,
            "utilisateurid" => $entity->utilisateurId,
            "appareilinfo"=> $entity->appareil,
            "expireat" => $entity->expireAt->format("Y-m-d H:i:s"),
        ];
    }

    protected function formatMutableData(Entity $entity): array
    {
        return [];
    }
}