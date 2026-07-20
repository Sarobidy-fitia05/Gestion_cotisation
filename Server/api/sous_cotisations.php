<?php
    require_once "../config/database.php";
    header("Content-Type: application/json");
    header("Access-Control-Allow-Origin: http://localhost:5173");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");

    $database = new Database();
    $db = $database->connect();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == "GET") {

        if (isset($_GET['id']) && empty($_GET['id'])) {
            $id = intval($_GET['id']);

            $query = "SELECT * FROM sous_cotisations WHERE id = :id";
            $stmt = $db->prepare($queryy);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $sous_cotisations = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($sous_cotisations) {
                echo json_decode($sous_cotisations);
            } else{
                http_response_code(404);
                echo json_encode(["message" => " tsisy ltie a tsisy"]);
            }
        } else {
            $query = "SELECT * FROM sous_cotisations";
            $stmt = $db->prepare($query);
            $stmt->execute();
    
            $sous_cotisation = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
            echo json_encode($sous_cotisation);

        }

        
    }

    if ($method === "POST") {
        $data = json_decode(file_get_contents("php://input"));

        if (
            !isset($data->nom) ||
            !isset($data->montant_par_personne) ||
            !isset($data->date_fin) ||
            !isset($data->statut) ||
            !isset($data->created_at) 
        ) {
            echo json_encode(["message" => "donnée incomplète"]);

            exit;
        }
        $query = "INSERT INTO sous_cotisations (nom, montant_par_personne, date_fin, statut, created_at) 
                VALUES (:nom, :montant_par_personne, :date_fin, :statut, :created_at)";

        $stmt = $db->prepare($query);

        $stmt->bindParam(":nom", $data->nom);
        $stmt->bindParam(":montant_par_personne", $data->montant_par_personne);
        $stmt->bindParam(":date_fin", $data->date_fin);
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
    $query = "UPDATE sous_cotisations SET nom = :nom montant_par_personne = :montant_par_personne, date_fin = :date_fin, statut = :statut,  WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":id", $data->id);
    $stmt->bindParam(":nom", $data->nom);
    $stmt->bindParam("montant_par_personne", $data->montant_par_personne);
    $stmt->bindParam("date_fin", $data->date_fin);
    $stmt->bindParam("statut", $data->statut);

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

    $query = "DELETE FROM sous_cotisations WHERE id = :id";
     $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $data->id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Supression du membre avec succé"]);
    } else {
        echo json_encode(["message" => "Erreur de supression    "]);
    }

}