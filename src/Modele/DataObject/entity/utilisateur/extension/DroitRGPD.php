<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\extension;

use Exception;

class DroitRGPD
{
    private array $droits;
    private string $idUtilisateur;

    /**
     * @return int
     */
    public function getIdUtilisateur(): string
    {
        return $this->idUtilisateur;
    }

    /**
     * @param string $idU
     */
    public function setIdUtilisateur(string $idU): void
    {
        $this->idUtilisateur = $idU;
    }
    /**
     * @return array
     */
    public function getDroits(): array
    {
        return $this->droits;
    }

    /*  @param array $droits
     */
    public function updateDroits(array $droits): void
    {
        foreach ($this->droits as $key => $value){      //on parcourt tous les droits actuels
            if(isset($droits[$key])){                   //si la case du droit est cochée dans le formulaire, elle apparait dans $droits comme {"[droit]" => "on"}
                $this->droits[$key] = "on";             //donc, il est accepté
            } else if($this->droits[$key] == "on"){     //sinon, elle n'apparait pas donc le droit est refusé (on vérifie si le droit a été modifié)
                $this->droits[$key] = "off";            //on refuse
            }                                           //et sinon on ne fait rien car il est toujours refusé et ne change pas
        }
    }

    /**
     * @throws \Exception
     */
    public function getValueDroit(String $droit): String
    {
        try{
            if(!isset($this->droits[$droit])){
                throw new Exception("Ce droit n'existe pas");
            }
        } catch (Exception $e){
            printf($e->getMessage());
        }
        return $this->droits[$droit];
    }

    public function __construct(
        string $idUtilisateur,
        array $droits = [
            "contactMail" => "off",
            "contactSms" => "off",
            "sollicitationMentorat" => "off",
            "sollicitationTableRonde" => "off",
            "sollicitationIntervention" => "off",
            "visibleNomPrenom" => "off",
            "visibleMail" => "off",
            "visibleTel" => "off",
            "visibleEntreprise" => "off",
            "visibleDepartement" => "off",
            "visibleAnneeDiplome" => "off",
            "visiblePhotoProfil" => "off",
        ]
    )
    {
        $this->idUtilisateur = $idUtilisateur;
        $this->droits = $droits;
    }

}