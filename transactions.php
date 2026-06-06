<?php

require "connection.php";
require "helper/response.php";
$method = $_SERVER["REQUEST_METHOD"];
try{
    if(
        $method == "GET"
        &&
        isset($_GET["summary"])
    ){
        $query =
        "SELECT
            type,
            SUM(amount) as total
        FROM transactions
        GROUP BY type";
        $stmt = $connection->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(
            200,
            "Summary retrieved",
            $result
        );
    }

    elseif($method == "GET"){
        $query = "SELECT * FROM transactions";
        $stmt = $connection->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(
            200,
            "Transactions retrieved",
            $result
        );
    }

    
    elseif($method == "POST"){
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );
        if(
            empty($data["type"])
            ||
            empty($data["amount"])
            ||
            empty($data["airline_id"])
        ){

            response(
                422,
                "Required fields missing"
            );
        }

        $connection->beginTransaction();
        $query =
        "INSERT INTO transactions
        (
            type,
            amount,
            description,
            date,
            airline_id
        )
        VALUES
        (
            ?,?,?,?,?
        )";

        $stmt = $connection->prepare($query);
        $stmt->execute([
            $data["type"],
            $data["amount"],
            $data["description"] ?? null,
            $data["date"],
            $data["airline_id"]
        ]);

        if($data["type"] == "sell"){
            $query =
            "UPDATE airlines
            SET current_balance =
            current_balance + ?
            WHERE airline_id = ?";

        }else{
            $query =
            "UPDATE airlines
            SET current_balance =
            current_balance - ?
            WHERE airline_id = ?";
        }

        $stmt = $connection->prepare($query);
        $stmt->execute([
            $data["amount"],
            $data["airline_id"]
        ]);

        $connection->commit();
        response(
            200,
            "Transaction Added Successfully"
        );
    }

}
catch(Exception $e){
    if($connection->inTransaction()){
        $connection->rollBack();
    }
    response(
        500,
        $e->getMessage()
    );
}

?>