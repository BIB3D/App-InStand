<?php
// api.php - Backend Semplice per InStand App
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$dataFile = 'data.json';
$uploadDir = 'uploads/';

// GESTIONE RICHIESTE
$method = $_SERVER['REQUEST_METHOD'];

// 1. LETTURA DATI (GET)
if ($method === 'GET') {
    if (file_exists($dataFile)) {
        echo file_get_contents($dataFile);
    } else {
        // Se non esiste, restituisce un oggetto vuoto o default
        echo json_encode(["status" => "empty"]);
    }
    exit;
}

// 2. SALVATAGGIO DATI o UPLOAD (POST)
if ($method === 'POST') {
    
    // A. È un upload di file?
    if (isset($_FILES['file'])) {
        $targetFile = $uploadDir . basename($_FILES["file"]["name"]);
        // Rinomina se esiste già per evitare sovrascritture (opzionale, qui semplice)
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            echo json_encode([
                "status" => "success", 
                "url" => "uploads/" . basename($_FILES["file"]["name"])
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Errore upload"]);
        }
        exit;
    }

    // B. È un salvataggio dati (JSON)?
    $input = file_get_contents('php://input');
    if ($input) {
        // Verifica che sia JSON valido
        $decoded = json_decode($input);
        if ($decoded) {
            file_put_contents($dataFile, json_encode($decoded, JSON_PRETTY_PRINT));
            echo json_encode(["status" => "saved"]);
        } else {
            echo json_encode(["status" => "error", "message" => "JSON non valido"]);
        }
        exit;
    }
}
?>