<?php

session_start();

use appl\Controller;

function my_autoloader($class_name)
{
    $path = __DIR__ . '/' . str_replace('\\', DIRECTORY_SEPARATOR, $class_name) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
}

spl_autoload_register('my_autoloader');

$controllers = [
    'Kino' => 'kino\Kino',
    'Auth' => 'auth\Auth',
    'Admin' => 'admin\Admin',
];

try {
    $sub    = empty($_GET['sub'])    ? 'Kino'  : $_GET['sub'];
    $action = empty($_GET['action']) ? 'index' : $_GET['action'];

    if (!isset($controllers[$sub]) || !preg_match('/^[a-z][a-zA-Z0-9]*$/', $action)) {
        Controller::http404();
    }

    $class = $controllers[$sub];
    $controller = new $class;
    echo $controller->$action();
} catch (Exception $e) {
    echo 'Błąd: [' . $e->getCode() . '] ' . $e->getMessage();
}
