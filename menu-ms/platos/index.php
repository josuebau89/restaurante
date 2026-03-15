<?php

//Index de microservicio

$request_uri = $_SERVER['REQUEST_URI'];
echo $request_uri;

$endpoint = str_replace('/menu','',$request_uri);
echo $endpoint;

switch ($endpoint) {
    case '/platos/':
        //incluir controller
        require_once 'controllers/PlatoController.php';
        $controller = new PlatoController();
        $controller->obtenerPlatos();
        break;
    case '/categorias/':
        require_once 'controllers/CategoriaController.php';
        $controller = new CategoriaController();
        $controller->obtenerCategorias();
        break;
    default:
        http_response_code(404);
        echo json_encode(["error" => "endpoint no encontrado"]);
        break;
}
?>