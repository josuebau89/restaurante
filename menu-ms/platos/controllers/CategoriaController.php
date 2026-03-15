<?php

class CategoriaController{

    public function obtenerCategorias(){

        $categorias = [
            ["id"=>1,"nombre"=>"antojitos"],
            ["id"=>2,"nombre"=>"bebidas"],
            ["id"=>3,"nombre"=>"postres"]
        ];

        header('Content-Type: application/json');

        echo json_encode($categorias);
    }

}

?>