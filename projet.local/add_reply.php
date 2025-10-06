<?php
require_once 'config.php';
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = Database::getConnection();

    
    $author = trim($_POST['author'] ?? '');        
    $content = trim($_POST['content'] ?? '');      
    $email = trim($_POST['email'] ?? '');          
    $question_id = $_POST['question_id'] ?? '';    
    if (!empty($author) && !empty($content)) {
        try {
            // Insertion avec les bonnes données
            $stmt = $pdo->prepare("INSERT INTO reponses (contenu_reponse, replyer_name, replyer_mail ) VALUES (?, ?, ?)");
            $stmt->execute([$content, $author, $email]);
            
            // Rediriger vers la page principale après ajout
            header("Location: accueil.php");
            exit();
        } catch (PDOException $e) {
            echo "Erreur lors de l'ajout : " . $e->getMessage();
        }
    } else {
        echo "Veuillez remplir tous les champs obligatoires (nom et réponse).";
    }
}
?>