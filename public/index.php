<?php

require_once dirname(__DIR__).'/app/core/classeDatabase.php';
require_once dirname(__DIR__) . '/app/core/classeRouteur.php';

$database = new Database();

$pdo = $database->getConnection();



$router = new Routeur();

$router->run();

//var_dump($pdo);