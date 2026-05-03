<?php
    require_once "../config/database.php";
    header("Content-Type: application/json");

    $database = new Database();
    $db = $database->connect();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == "GET") {
        $query = "SELECT * FROM `cotisations";
        $stmt = db->prepare($query);
        $stmt->execute();

        $cotisations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($cotisations);
        
    }