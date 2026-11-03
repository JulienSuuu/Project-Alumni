<?php
require_once __DIR__ . "/../src/Modele/Repository/ConnexionBaseDeDonnees.php" ;

use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

$model = ConnexionBaseDeDonnees::getInstance();
echo $model->getPdo()->getAttribute(PDO::ATTR_CONNECTION_STATUS);
?>
