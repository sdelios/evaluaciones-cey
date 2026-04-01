<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/db.php';
require __DIR__ . '/../app/core/Controller.php';

$c = $_GET['c'] ?? 'Examen';
$a = $_GET['a'] ?? 'crear';

$controllerClass = $c . 'Controller';
$controllerFile  = __DIR__ . '/../app/controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
  http_response_code(404);
  exit("Controller no encontrado: $controllerClass");
}

require $controllerFile;

$controller = new $controllerClass();

if (!method_exists($controller, $a)) {
  http_response_code(404);
  exit("Acción no encontrada: $a");
}

$controller->$a();