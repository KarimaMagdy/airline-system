<?php
require "connection.php";
require "helper/response.php";
$method = $_SERVER["REQUEST_METHOD"];
try{
    if($method == "GET"){
        $query = "SELECT * FROM aircraft";
        $stmt = $connection->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(
            200,
            "Aircraft retrieved",
            $result
        );
    }

    elseif($method == "POST"){
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if(
            empty($data["model"])
            ||
            empty($data["capacity"])
            ||
            empty($data["airline_id"])
        ){
            response(
                422,
                "Required fields missing"
            );
        }

        $query =
        "INSERT INTO aircraft
        (
            model,
            capacity,
            airline_id
        )
        VALUES
        (
            ?,?,?
        )";

        $stmt = $connection->prepare($query);
        $stmt->execute([
            $data["model"],
            $data["capacity"],
            $data["airline_id"]
        ]);
        response(
            200,
            "Aircraft Added Successfully"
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