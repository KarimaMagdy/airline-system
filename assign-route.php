<?php
require "connection.php";
require "helper/response.php";
$data = json_decode(
    file_get_contents("php://input"),
    true
);

try{
    $query =
    "INSERT INTO aircraft_routes
    (
        aircraft_id,
        route_id,
        departure_datetime,
        arrival_datetime,
        passengers_count,
        ticket_price
    )
    VALUES
    (
        ?,?,?,?,?,?
    )";

    $stmt = $connection->prepare($query);
    $stmt->execute([
        $data["aircraft_id"],
        $data["route_id"],
        $data["departure_datetime"],
        $data["arrival_datetime"],
        $data["passengers_count"],
        $data["ticket_price"]
    ]);
    response(
        200,
        "Route Assigned Successfully"
    );

}
catch(Exception $e){
    response(
        500,
        $e->getMessage()
    );
}
?>