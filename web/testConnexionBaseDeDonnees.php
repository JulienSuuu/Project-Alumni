<?php

use WebApp\Modele\Repository\ConnexionBaseDeDonnees;

require_once __DIR__ . "/../src/Modele/Repository/ConnexionBaseDeDonnees.php";
$model = ConnexionBaseDeDonnees::getInstance();
echo $model->getPdo()->getAttribute(PDO::ATTR_CONNECTION_STATUS);
?>