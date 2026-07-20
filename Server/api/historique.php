<?php
require_once "../config/database.php";

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$database = new Database();

$db = $database->connect();

$method = $_SERVER['REQUEST_METHOD'];

    if($method == "GET") {
        $query = "SELECT * FROM caisses";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $caissess = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($caissess);
        $query = "SELECT * FROM cotisations INNER JOIN members ON cotisations.member_id = members.id";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $cotisation = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($cotisation);

        $query = "SELECT * FROM paiements INNER JOIN members ON paiements.member_id  = members.id";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($paiements);
    }