<?php

require_once "../config/database.php";

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$database = new Database();
$db = $database->connect();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === "GET") {

    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id = intval($_GET['id']);

        $query = "SELECT * FROM caisses WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $caisses = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($caisses) {
            echo json_encode($caisses);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "caisses not found"]);
        }
    } else {
        $query = "SELECT * FROM caisses";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $caissess = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($caissess);
    }

}
if ($method  === "POST") {
    $data = json_decode(file_get_contents("php://input"));

    if (
        !isset($data->type) || 
        !isset($data->solde) 
    ) {
        echo json_encode([
            "message"=>"donnée incompètes"
        ]);
        exit;
    }
    $query = "INSERT INTO caisses (type, solde) VALUES (:type, :solde)";

    $stmt = $db->prepare($query);

    $stmt->bindParam("type", $data->type);
    $stmt->bindParam("solde", $data->solde);
    if ($stmt->execute()) {
        echo json_encode([
            "message" => "membre ajouté avec succès"
        ]);
    } else{
        echo json_encode([
            "message" => "Erreur lors de l'ajout"
        ]);
    }
}


if ($method  === "PUT") {
    $data = json_decode(file_get_contents("php://input"));

    if (
        !isset($data->id) 
    ) {
        echo json_encode([
            "message"=>"id requise"
        ]);
        exit;
    }
    $query = "UPDATE caisses SET type = :type, solde = :solde WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":id", $data->id);
    $stmt->bindParam(":type", $data->type);
    $stmt->bindParam(":solde", $data->solde);

    if ($stmt->execute()) {
        echo json_encode([
            "message" => "modification du membre avec succès"
        ]);
    } else{
        echo json_encode([
            "message" => "Erreur lors de la modification"
        ]);
    }
}

if ($method === "DELETE") {
    $data = json_decode(file_get_contents("php://input"));

    if (
        !isset($data->id) 
    ) {
        echo json_encode([
            "message"=>"id requise"
        ]);
        exit;
    }

    $query = "DELETE FROM caisses WHERE id = :id";
     $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $data->id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Supression du membre avec succé"]);
    } else {
        echo json_encode(["message" => "Erreur de supression    "]);
    }

}