<?php
    require_once "../config/database.php";

    header("Access-Control-Allow-Origin: http://localhost:5173");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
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
        $query = "SELECT * FROM cotisations";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $cotisation = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($cotisation);
    }

        
    }

    if ($method === "POST") {
        $data = json_decode(file_get_contents("php://input"));

        if (
            !isset($data->montant) ||
            !isset($data->member_id) ||
            !isset($data->type) ||
            !isset($data->statut) ||
            !isset($data->type_cotisation) 
        ) {
            echo json_encode(["message" => "donnée incomplète"]);

            exit;
        }
        $query = "INSERT INTO cotisations (montant, member_id, type, statut, type_cotisation) 
                VALUES (:montant, :member_id, :type, :statut, :type_cotisation)";

        $stmt = $db->prepare($query);

        $stmt->bindParam(":montant", $data->montant);
        $stmt->bindParam(":member_id", $data->member_id);
        $stmt->bindParam(":type", $data->type);
        $stmt->bindParam(":statut", $data->statut);
        $stmt->bindParam(":type_cotisation", $data->type_cotisation);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Cotisation ajoutée avec succès"]);
        }else{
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
    $query = "UPDATE cotisations SET montant = :montant, type = :type, statut = :statut, type_cotisation = :type_cotisation WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":id", $data->id);
    $stmt->bindParam("montant", $data->montant);
    $stmt->bindParam("type", $data->type);
    $stmt->bindParam("statut", $data->statut);
    $stmt->bindParam("type_cotisation", $data->type_cotisation);        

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

    $query = "DELETE FROM cotisations WHERE id = :id";
     $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $data->id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Supression du membre avec succé"]);
    } else {
        echo json_encode(["message" => "Erreur de supression    "]);
    }

}