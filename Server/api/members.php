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

        $query = "SELECT * FROM members WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($member) {
            echo json_encode($member);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Member not found"]);
        }
    } else {
        $query = "SELECT * FROM members";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($members);
    }

}

if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"));

    if (
        !isset($data->nom) ||
        !isset($data->prenom) ||
        !isset($data->telephone) ||
        !isset($data->adresse) ||
        !isset($data->poste)
    ) {
        echo json_encode([
            "message" => "Données incomplètes"
        ]);
        exit;
    }

    $query = "
        INSERT INTO members 
        (nom, prenom, telephone, adresse, poste)
        VALUES 
        (:nom, :prenom, :telephone, :adresse, :poste)
    ";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":nom", $data->nom);
    $stmt->bindParam(":prenom", $data->prenom);
    $stmt->bindParam(":telephone", $data->telephone);
    $stmt->bindParam(":adresse", $data->adresse);
    $stmt->bindParam(":poste", $data->poste);

    if ($stmt->execute()) {

        // Récupérer l'ID généré par MySQL
        $id = $db->lastInsertId();

        echo json_encode([
            "id" => (int) $id,
            "nom" => $data->nom,
            "prenom" => $data->prenom,
            "telephone" => $data->telephone,
            "adresse" => $data->adresse,
            "poste" => $data->poste
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "message" => "Erreur lors de l'ajout"
        ]);
    }
}


// if ($method  === "PUT") {
//     $data = json_decode(file_get_contents("php://input"));

//     if (
//         !isset($data->id) 
//     ) {
//         echo json_encode([
//             "message"=>"id requise"
//         ]);
//         exit;
//     }
//     $query = "UPDATE members SET nom = :nom, prenom = :prenom, telephone = :telephone, adresse = :adresse,  poste = :poste WHERE id = :id";

//     $stmt = $db->prepare($query);

//     $stmt->bindParam(":id", $data->id);
//     $stmt->bindParam(":nom", $data->nom);
//     $stmt->bindParam(":prenom", $data->prenom);
//     $stmt->bindParam(":telephone", $data->telephone);
//     $stmt->bindParam(":adresse", $data->adresse);
//     $stmt->bindParam(":poste", $data->poste);

//     if ($stmt->execute()) {
//         echo json_encode([
//             "message" => "modification du membre avec succès"
//         ]);
//     } else{
//         echo json_encode([
//             "message" => "Erreur lors de la modification"
//         ]);
//     }
// }


if ($method === "PUT") {

    $data = json_decode(file_get_contents("php://input"));

    if (
        !isset($data->id) ||
        !isset($data->nom) ||
        !isset($data->prenom) ||
        !isset($data->telephone) ||
        !isset($data->adresse) ||
        !isset($data->poste)
    ) {
        echo json_encode([
            "message" => "Données incomplètes"
        ]);
        exit;
    }

    $query = "
        UPDATE members
        SET
            nom = :nom,
            prenom = :prenom,
            telephone = :telephone,
            adresse = :adresse,
            poste = :poste
        WHERE id = :id
    ";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":id", $data->id);
    $stmt->bindParam(":nom", $data->nom);
    $stmt->bindParam(":prenom", $data->prenom);
    $stmt->bindParam(":telephone", $data->telephone);
    $stmt->bindParam(":adresse", $data->adresse);
    $stmt->bindParam(":poste", $data->poste);

    if ($stmt->execute()) {

        echo json_encode([
            "id" => (int) $data->id,
            "nom" => $data->nom,
            "prenom" => $data->prenom,
            "telephone" => $data->telephone,
            "adresse" => $data->adresse,
            "poste" => $data->poste
        ]);

    } else {

        http_response_code(500);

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

    $query = "DELETE FROM members WHERE id = :id";
     $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $data->id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Supression du membre avec succé"]);
    } else {
        echo json_encode(["message" => "Erreur de supression    "]);
    }

}