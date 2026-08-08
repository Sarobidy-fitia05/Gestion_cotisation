<?php

require_once "../config/database.php";

// ==============================
// HEADERS
// ==============================

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Gestion de la requête OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ==============================
// CONNEXION BASE DE DONNÉES
// ==============================

$database = new Database();
$db = $database->connect();

$method = $_SERVER['REQUEST_METHOD'];

// ============================================================
// GET
// ============================================================

// if ($method === "GET") {

//     // --------------------------
//     // GET /cotisations.php?id=5
//     // --------------------------

//     if (isset($_GET['id']) && !empty($_GET['id'])) {

//         $id = intval($_GET['id']);

//          $query = "
//             SELECT
//                 c.id,
//                 c.montant,
//                 c.member_id,
//                 c.type,
//                 c.statut,
//                 c.type_cotisation,
//                 m.nom,
//                 m.prenom
//             FROM cotisations c
//             INNER JOIN members m ON c.member_id = m.id
//             ORDER BY c.id DESC
//         ";

//         $stmt = $db->prepare($query);

//         $stmt->bindParam(":id", $id, PDO::PARAM_INT);

//         $stmt->execute();

//         $cotisation = $stmt->fetch(PDO::FETCH_ASSOC);

//         if ($cotisation) {

//             echo json_encode($cotisation);

//         } else {

//             http_response_code(404);

//             echo json_encode([
//                 "message" => "Cotisation introuvable"
//             ]);
//         }

//     } else {

//         // --------------------------
//         // GET /cotisations.php
//         // --------------------------

//         $query = "
//             SELECT *
//             FROM cotisations
//             ORDER BY id DESC
//         ";

//         $stmt = $db->prepare($query);

//         $stmt->execute();

//         $cotisations = $stmt->fetchAll(PDO::FETCH_ASSOC);

//         echo json_encode($cotisations);
//     }

//     exit;
// }


// ============================================================
// GET
// ============================================================

if ($method === "GET") {

    // ========================================================
    // GET UNE COTISATION
    // Exemple : cotisations.php?id=5
    // ========================================================

    if (isset($_GET['id']) && !empty($_GET['id'])) {

        $id = intval($_GET['id']);

        $query = "
            SELECT
                c.id,
                c.montant,
                c.member_id,
                c.type,
                c.statut,
                c.type_cotisation,
                m.nom AS nom,
                m.prenom AS prenom
            FROM cotisations c
            INNER JOIN members m ON c.member_id = m.id
            WHERE c.id = :id
        ";

        $stmt = $db->prepare($query);

        $stmt->bindParam(
            ":id",
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $cotisation = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cotisation) {

            echo json_encode($cotisation);

        } else {

            http_response_code(404);

            echo json_encode([
                "message" => "Cotisation introuvable"
            ]);
        }

    } else {

        // ====================================================
        // GET TOUTES LES COTISATIONS
        // Exemple : cotisations.php
        // ====================================================

        $query = "
            SELECT
                c.id,
                c.montant,
                c.member_id,
                c.type,
                c.statut,
                c.type_cotisation,
                m.nom AS nom,
                m.prenom AS prenom
            FROM cotisations c
            INNER JOIN members m ON c.member_id = m.id
            ORDER BY c.id DESC
        ";

        $stmt = $db->prepare($query);

        $stmt->execute();

        $cotisations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($cotisations);
    }

    exit;
}

// ============================================================
// POST - CRÉER UNE COTISATION
// ============================================================

if ($method === "POST") {

    $data = json_decode(
        file_get_contents("php://input")
    );

    // Vérification JSON
    if (!$data) {

        http_response_code(400);

        echo json_encode([
            "message" => "Données JSON invalides"
        ]);

        exit;
    }

    // Vérification des champs obligatoires
    if (
        !isset($data->montant) ||
        !isset($data->member_id) ||
        !isset($data->type) ||
        !isset($data->statut) ||
        !isset($data->type_cotisation)
    ) {

        http_response_code(400);

        echo json_encode([
            "message" => "Données incomplètes"
        ]);

        exit;
    }

    // --------------------------
    // INSERT
    // --------------------------

    $query = "
        INSERT INTO cotisations
        (
            montant,
            member_id,
            type,
            statut,
            type_cotisation
        )
        VALUES
        (
            :montant,
            :member_id,
            :type,
            :statut,
            :type_cotisation
        )
    ";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":montant", $data->montant);
    $stmt->bindParam(":member_id", $data->member_id);
    $stmt->bindParam(":type", $data->type);
    $stmt->bindParam(":statut", $data->statut);
    $stmt->bindParam(":type_cotisation", $data->type_cotisation);

    // --------------------------
    // EXÉCUTION
    // --------------------------

    if ($stmt->execute()) {

        // Récupération de l'ID créé
        $id = $db->lastInsertId();

        // Réponse compatible React Admin
        echo json_encode([
            "id" => (int) $id,
            "montant" => $data->montant,
            "member_id" => $data->member_id,
            "type" => $data->type,
            "statut" => $data->statut,
            "type_cotisation" => $data->type_cotisation
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "message" => "Erreur lors de l'ajout de la cotisation"
        ]);
    }

    exit;
}

// ============================================================
// PUT - MODIFIER UNE COTISATION
// ============================================================

if ($method === "PUT") {

    $data = json_decode(
        file_get_contents("php://input")
    );

    // Vérification JSON
    if (!$data) {

        http_response_code(400);

        echo json_encode([
            "message" => "Données JSON invalides"
        ]);

        exit;
    }

    // Vérification des champs
    if (
        !isset($data->id) ||
        !isset($data->montant) ||
        !isset($data->type) ||
        !isset($data->statut) ||
        !isset($data->type_cotisation)
    ) {

        http_response_code(400);

        echo json_encode([
            "message" => "Données incomplètes"
        ]);

        exit;
    }

    // --------------------------
    // UPDATE
    // --------------------------

    $query = "
        UPDATE cotisations
        SET
            montant = :montant,
            type = :type,
            statut = :statut,
            type_cotisation = :type_cotisation
        WHERE id = :id
    ";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":id", $data->id);
    $stmt->bindParam(":montant", $data->montant);
    $stmt->bindParam(":type", $data->type);
    $stmt->bindParam(":statut", $data->statut);
    $stmt->bindParam(":type_cotisation", $data->type_cotisation);

    // --------------------------
    // EXÉCUTION
    // --------------------------

    if ($stmt->execute()) {

        // Retour compatible React Admin
        echo json_encode([
            "id" => (int) $data->id,
            "montant" => $data->montant,
            "member_id" => $data->member_id ?? null,
            "type" => $data->type,
            "statut" => $data->statut,
            "type_cotisation" => $data->type_cotisation
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "message" => "Erreur lors de la modification de la cotisation"
        ]);
    }

    exit;
}

// ============================================================
// DELETE - SUPPRIMER UNE COTISATION
// ============================================================

if ($method === "DELETE") {

    $data = json_decode(
        file_get_contents("php://input")
    );

    // Vérification JSON
    if (!$data) {

        http_response_code(400);

        echo json_encode([
            "message" => "Données JSON invalides"
        ]);

        exit;
    }

    // Vérification ID
    if (!isset($data->id)) {

        http_response_code(400);

        echo json_encode([
            "message" => "ID requis"
        ]);

        exit;
    }

    $id = intval($data->id);

    // --------------------------
    // Vérifier que la cotisation existe
    // --------------------------

    $checkQuery = "
        SELECT id
        FROM cotisations
        WHERE id = :id
    ";

    $checkStmt = $db->prepare($checkQuery);

    $checkStmt->bindParam(
        ":id",
        $id,
        PDO::PARAM_INT
    );

    $checkStmt->execute();

    $cotisation = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$cotisation) {

        http_response_code(404);

        echo json_encode([
            "message" => "Cotisation introuvable"
        ]);

        exit;
    }

    // --------------------------
    // DELETE
    // --------------------------

    $query = "
        DELETE FROM cotisations
        WHERE id = :id
    ";

    $stmt = $db->prepare($query);

    $stmt->bindParam(
        ":id",
        $id,
        PDO::PARAM_INT
    );

    // --------------------------
    // EXÉCUTION
    // --------------------------

    if ($stmt->execute()) {

        // Réponse compatible React Admin
        echo json_encode([
            "id" => $id
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "message" => "Erreur lors de la suppression de la cotisation"
        ]);
    }

    exit;
}

// ============================================================
// MÉTHODE HTTP NON SUPPORTÉE
// ============================================================

http_response_code(405);

echo json_encode([
    "message" => "Méthode HTTP non autorisée"
]);

?>