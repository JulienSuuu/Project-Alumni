<?php
use src\Modele\Repository\ConnexionBaseDeDonnees as ConnexionBaseDeDonnees;

$model = ConnexionBaseDeDonnees::getInstance();
echo $model->getPdo()->getAttribute(PDO::ATTR_CONNECTION_STATUS);
?>