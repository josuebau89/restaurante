<?php

require_once 'controllers/ReservationController.php';

$controller = new ReservationController();
$controller->obtenerReservaciones();

?>