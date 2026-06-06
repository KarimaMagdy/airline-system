<?php
require "connection.php";
require "repos/AirlineRepo.php";
require "helper/response.php";
$method = $_SERVER["REQUEST_METHOD"];
try{
    if(
        $method == "GET"
        &&
        !isset($_GET["id"])
        &&
        !isset($_GET["name"])
    ){
        $query = "SELECT * FROM airlines";
        $stmt = $connection->prepare($query);
        $stmt->execute();
        $result =
        $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(
            200,
            "Airlines retrieved",
            $result
        );
    }

    elseif(
        $method == "GET"
        &&
        isset($_GET["id"])
    ){
        $id = $_GET["id"];
        $query =
        "SELECT * FROM airlines
         WHERE airline_id = ?";
        $stmt =
        $connection->prepare($query);
        $stmt->execute([$id]);
        $result =
        $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$result){
            response(
                404,
                "Airline not found"
            );
        }
        response(
            200,
            "Airline retrieved",
            $result
        );
    }

    elseif(
        $method == "GET"
        &&
        isset($_GET["name"])
    ){
        $name = $_GET["name"];
        $query =
        "SELECT * FROM airlines
         WHERE airline_name LIKE ?";

        $stmt =
        $connection->prepare($query);
        $stmt->execute(["%$name%"]);
        $result =
        $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(
            200,
            "Airlines retrieved",
            $result
        );
    }


elseif($method == "POST"){
    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    if(empty($data["airline_name"])){
        response(
            422,
            "Airline name is required"
        );
    }

    $query = "INSERT INTO airlines
    (
        airline_name,
        address,
        phone,
        contact_person,
        current_balance
    )
    VALUES
    (
        ?,?,?,?,?
    )";

    $stmt = $connection->prepare($query);
    $stmt->execute([
        $data["airline_name"],
        $data["address"] ?? null,
        $data["phone"] ?? null,
        $data["contact_person"] ?? null,
        $data["current_balance"] ?? 0
    ]);
    response(
        200,
        "Airline Added Successfully"
    );
}

elseif($method == "DELETE"){
    if(!isset($_GET["id"])){
        response(
            400,
            "ID is required"
        );
    }

    $id = $_GET["id"];
    $query =
    "DELETE FROM airlines
    WHERE airline_id = ?";
    $stmt =
    $connection->prepare($query);
    $stmt->execute([$id]);
    response(
        200,
        "Airline Deleted Successfully"
    );
}
elseif($method == "PATCH"){
    $data = json_decode(file_get_contents("php://input"), true);
    if(!isset($_GET["id"])){
        response(400,"ID is required");
    }
    $id = $_GET["id"];
    $query = "SELECT * FROM airlines WHERE airline_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->execute([$id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$result){
        response(404,"Airline not found");
    }

    $airline_name = $data["airline_name"] ?? $result["airline_name"];
    $address = $data["address"] ?? $result["address"];
    $phone = $data["phone"] ?? $result["phone"];
    $contact_person = $data["contact_person"] ?? $result["contact_person"];
    $current_balance = $data["current_balance"] ?? $result["current_balance"];

    $query = "UPDATE airlines SET
        airline_name = ?,
        address = ?,
        phone = ?,
        contact_person = ?,
        current_balance = ?
        WHERE airline_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->execute([
        $airline_name,
        $address,
        $phone,
        $contact_person,
        $current_balance,
        $id
    ]);
    response(200,"Airline Updated Successfully");
}
}
catch(Exception $e){
    response(
        500,
        $e->getMessage()
    );
}
?>