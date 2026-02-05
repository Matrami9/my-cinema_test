<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/MovieController.php';

$controller = new MovieController();
$action = $_GET['action'] ?? '';

switch($action) {
    case 'listMovies':  
        $controller->read();
        break;

    case 'addMovie':
        $controller->create();
        break;

    case 'deleteMovie':
         $controller->delete();
        break;

    case 'updateMovie':
        $controller->update();
    break;

    default:
        echo json_encode(["message" => "Bienvenue sur l'API My Cinema"]);
        break;

}