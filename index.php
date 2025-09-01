<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'controllers/MaestroController.php';

$controller = new MaestroController();

if (isset($_GET['accion']) && $_GET['accion'] == 'crear') {
    $controller->crear();
} elseif (isset($_GET['accion']) && $_GET['accion'] == 'guardar') {
    $controller->guardar();
} elseif (isset($_GET['accion']) && $_GET['accion'] == 'editar' && isset($_GET['id'])) {
    $controller->editar($_GET['id']);
} elseif (isset($_GET['accion']) && $_GET['accion'] == 'actualizar') {
    $controller->actualizar();
} elseif (isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    $controller->eliminar($_GET['id']);
} elseif (isset($_GET['buscar'])) {
    $controller->buscar($_GET['buscar']);
} elseif (isset($_GET['id'])) {
    $controller->detalle($_GET['id']);
} else {
    $controller->listar();
}
