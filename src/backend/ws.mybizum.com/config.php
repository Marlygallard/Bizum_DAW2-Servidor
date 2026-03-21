<?php

//Esto evita errores de header already send
ob_start();

//Definir el entorno
define('ENVIROMENT', 'dev');

//Configurar errores segun el entorno
if (ENVIROMENT === 'dev') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    //LOG
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/logs/php_errors.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    //LOG
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/logs/php_errors.log');
}

//Constantes globales de rutas y bases de datos
define('DB_HOST1', getenv('DB_HOST1'));
define('DB_NAME1', getenv('DB_NAME1'));
define('DB_NAME2', getenv('DB_NAME2'));
define('DB_USER', getenv('DB_USER'));
define('DB_PASSWORD', getenv('DB_PASSWORD'));

//Ajustar la zona horaria
date_default_timezone_set('Europe/Madrid');
