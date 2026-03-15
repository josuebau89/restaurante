<?php

$url = "http://localhost/menu/platos/";

$curl = curl_init($url);

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);

curl close($curl);

header('Content-Type: application/json');

echo $response;

?>