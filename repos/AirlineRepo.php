<?php
function GetAllAirlines($connection){
    $query = "SELECT * FROM airlines";
    $stmt = $connection->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function GetAirlineByID($connection,$id){
    $query =
    "SELECT * FROM airlines
     WHERE airline_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function GetAirlineByName($connection,$name){
    $query =
    "SELECT * FROM airlines
     WHERE airline_name LIKE ?";
    $stmt = $connection->prepare($query);
    $stmt->execute(["%$name%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>