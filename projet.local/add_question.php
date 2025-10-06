<?php
require_once 'config.php';
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = Database::getConnection();

    $titre = $_POST['title'] ?? '';
    $description = $_POST['content'] ?? '';
    $email = $_POST['email'] ?? null;

    if (!empty($titre) && !empty($description)) {
        $stmt = $pdo->prepare("INSERT INTO questions (intitule_Question, description_question) VALUES (?, ?)");
        $stmt->execute([$titre, $description]);


        // Rediriger vers la page principale après ajout
        header("Location: accueil.php");
        exit();
    } else {
        echo "Veuillez remplir tous les champs obligatoires.";
    }
}
