<?php
// inscription.php
$mail = $_POST['email'];
$password = $_POST['password'];
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO personnes (mail, motDePasse) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email, $password_hash]);
header("Location: index.php?success=1");