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

        $query = "SELECT * FROM paiements WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $paiements = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($caisses) {
            echo json_encode($paiements);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "paiements not found"]);
        }
    } else {
        $query = "SELECT * FROM paiements";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($paiements);
    }

}
if ($method === "POST") {
        $data = json_decode(file_get_contents("php://input"));

        if (
            !isset($data->member_id) ||
            !isset($data->type) ||
            !isset($data->montant) ||
            !isset($data->mode_paiement) ||
            !isset($data->description) ||
            !isset($data->date_paiement) 
            
        ) {
            echo json_encode(["message" => "donnée incomplète"]);

            exit;
        }
        $query = "INSERT INTO paiements (member_id, type, montant, mode_paiement, description, date_paiement) 
                VALUES (:member_id, :type, :montant, :mode_paiement, :description, :date_paiement)";

        $stmt = $db->prepare($query);

        $stmt->bindParam(":member_id", $data->member_id);
        $stmt->bindParam(":type", $data->type);
        $stmt->bindParam(":montant", $data->montant);
        $stmt->bindParam(":mode_paiement", $data->mode_paiement);
        $stmt->bindParam(":description", $data->description);
        $stmt->bindParam(":date_paiement", $data->date_paiement);

        if ($stmt->execute()) {
            echo json_encode(["message" => "paiement ajoutée avec succès"]);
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
    $query = "UPDATE paiements SET member_id = :member_id, type = :type, montant = :montant, mode_paiement = :mode_paiement, description = :description, date_paiement = :date_paiement WHERE id = :id";

    $stmt = $db->prepare($query);

        $stmt->bindParam(":id", $data->id);
        $stmt->bindParam(":member_id", $data->member_id);
        $stmt->bindParam(":type", $data->type);
        $stmt->bindParam(":montant", $data->montant);
        $stmt->bindParam(":mode_paiement", $data->mode_paiement);
        $stmt->bindParam(":description", $data->description);
        $stmt->bindParam(":date_paiement", $data->date_paiement);       

    if ($stmt->execute()) {
        echo json_encode([
            "message" => "modification du paiement avec succès"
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

    $query = "DELETE FROM paiements WHERE id = :id";
     $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $data->id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Supression du membre avec succé"]);
    } else {
        echo json_encode(["message" => "Erreur de supression    "]);
    }

}