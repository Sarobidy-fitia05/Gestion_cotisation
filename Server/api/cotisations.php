<?php
    require_once "../config/database.php";
    header("Content-Type: application/json");

    $database = new Database();
    $db = $database->connect();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == "GET") {

        if (isset($_GET['id']) && empty($_GET['id'])) {
            $id = intval($_GET['id']);

            $query = "SELECT * FROM cotisations WHERE id = :id";
            $stmt = $db->prepare($queryy);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $cotisations = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($cotisations) {
                echo json_decode($cotisations);
            } else{
                http_response_code(404);
                echo json_encode(["message" => " tsisy ltie a tsisy"]);
            }
        }else {
            $query = "SELECT * FROM `cotisations";
            $stmt = db->prepare($query);
            $stmt->execute();
    
            $cotisations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
            echo json_encode($cotisations);

        }

        
    }