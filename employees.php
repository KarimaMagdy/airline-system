<?php

require "connection.php";
require "helper/response.php";
$method = $_SERVER["REQUEST_METHOD"];

try{
    if(
        $method == "GET"
        &&
        isset($_GET["name"])
    ){
        $name = $_GET["name"];
        $query =
        "SELECT * FROM employees
        WHERE name LIKE ?";
        $stmt =
        $connection->prepare($query);
        $stmt->execute(["%$name%"]);
        $result =
        $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(
            200,
            "Employees retrieved",
            $result
        );
    }
    elseif($method == "POST"){
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );
        if(
            empty($data["name"])
            ||
            empty($data["airline_id"])
        ){
            response(
                422,
                "Required fields missing"
            );
        }

        $query =
        "INSERT INTO employees
        (
            name,
            birth_date,
            gender,
            position,
            airline_id
        )
        VALUES
        (
            ?,?,?,?,?
        )";

        $stmt =
        $connection->prepare($query);
        $stmt->execute([
            $data["name"],
            $data["birth_date"] ?? null,
            $data["gender"] ?? null,
            $data["position"] ?? null,
            $data["airline_id"]
        ]);
        response(
            200,
            "Employee Added Successfully"
        );
    }
}
catch(Exception $e){
    response(
        500,
        $e->getMessage()
    );
}

?>