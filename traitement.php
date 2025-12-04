<?php

// Connexion à la base de données
$host = 'localhost';
$db = 'contact_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erreur' => 'Erreur de connexion à la base de données']);
    exit;
}

// Traitement du formulaire de contact
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $mail = isset($_POST['mail']) ? trim($_POST['mail']) : '';
    
    // Validation
    if (empty($nom) || empty($mail)) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Nom et email sont obligatoires']);
        exit;
    }
    
    // Validation email
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Email invalide']);
        exit;
    }
    
    // Sauvegarde en base de données
    try {
        // Vérifier si l'utilisateur existe déjà
        $checkStmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $checkStmt->execute([$mail]);
        $utilisateur = $checkStmt->fetch();
        
        if (!$utilisateur) {
            // Insérer le nouvel utilisateur
            $insertUserStmt = $pdo->prepare('INSERT INTO utilisateurs (nom, email) VALUES (?, ?)');
            $insertUserStmt->execute([$nom, $mail]);
            $userId = $pdo->lastInsertId();
        } else {
            $userId = $utilisateur['id'];
        }
        
        // Insérer le message de contact
        $stmt = $pdo->prepare('INSERT INTO messages (nom, mail) VALUES (?, ?)');
        $stmt->execute([$nom, $mail]);
        
        http_response_code(200);
        echo json_encode(['succes' => 'Message envoyé avec succès']);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['erreur' => 'Erreur lors de l\'enregistrement']);
        exit;
    }
}
?>