<?php

class ReservationController{

    public function obtenerReservaciones(){

        $reservaciones = [
            ["id"=>1,"cliente"=>"Carlos","mesa"=>5],
            ["id"=>2,"cliente"=>"Ana","mesa"=>3],
            ["id"=>3,"cliente"=>"Luis","mesa"=>8]
        ];

        header('Content-Type: application/json');

        echo json_encode($reservaciones);
    }

}

?>