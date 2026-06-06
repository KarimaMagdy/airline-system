<?php

require "connection.php";
require "helper/response.php";
$method = $_SERVER["REQUEST_METHOD"];

try{
    if($method == "GET"){
        $query = "SELECT * FROM routes";
        $stmt = $connection->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(
            200,
            "Routes retrieved",
            $result
        );
    }

    elseif($method == "POST"){
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );
        if(
            empty($data["origin"])
            ||
            empty($data["destination"])
        ){
            response(
                422,
                "Required fields missing"
            );
        }

        $query =
        "INSERT INTO routes
        (
            origin,
            destination,
            distance,
            classification
        )
        VALUES
        (
            ?,?,?,?
        )";

        $stmt = $connection->prepare($query);
        $stmt->execute([
            $data["origin"],
            $data["destination"],
            $data["distance"] ?? 0,
            $data["classification"] ?? "domestic"
        ]);
        response(
            200,
            "Route Added Successfully"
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