<?php

require '../repos/AirlineRepo.php';
require '../helper/response.php';

function GetAllAirlinesController($connection){
    $airlines = GetAllAirlines($connection);
    response(
        200,
        "Airlines retrieved",
        $airlines
    );
}

function GetAirlineByIDController($connection){
    if(!isset($_GET["id"])){
        response(
            400,
            "ID is required"
        );
    }

    $id = $_GET["id"];
    $airline =
    GetAirlineByID($connection,$id);
    if($airline == null){
        response(
            404,
            "Airline not found"
        );
    }

    response(
        200,
        "Airline retrieved",
        $airline
    );
}

function GetAirlineByNameController($connection){
    if(!isset($_GET["name"])){
        response(
            400,
            "Name is required"
        );
    }

    $name = $_GET["name"];
    $airlines =
    GetAirlineByName($connection,$name);
    response(
        200,
        "Airlines retrieved",
        $airlines
    );
}

?>