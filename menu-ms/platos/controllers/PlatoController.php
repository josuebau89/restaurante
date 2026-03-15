<?php

class PlatoController{

    public function obtenerPlatos(){

        $platos = [
            ["id"=>1,"nombre"=>"tacos","precio"=>15],
            ["id"=>2,"nombre"=>"quesadilla","precio"=>20],
            ["id"=>3,"nombre"=>"torta","precio"=>25]
        ];

        header('Content-Type: application/json');

        echo json_encode($platos);
    }

}