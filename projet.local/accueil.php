<?php
session_start();



?>

<!DOCTYPE html>
<html lang="fr">
<?php
require_once 'config.php';
require_once 'database.php';


$pdo = Database::getConnection();
// Vos requêtes ici
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Foire aux Questions</title>
    <link rel="stylesheet" href="styles.css">

</head>

<body>
    <header>
        <div class="container">
            <h1>Foire aux Questions</h1>
            <p>Trouvez rapidement les réponses à vos questions</p>
        </div>
    </header>

    <main class="container">
        <!-- Boutons d'action principaux -->
        <section class="action-buttons">
            <button class="btn btn-primary" id="askQuestionBtn">Poser une question</button>
        </section>

        <!-- Liste des questions/réponses -->
        <section class="faq-section">
            <h2>Questions fréquentes</h2>
            <?php


            // Récupération des questions FAQ
            $sql = "SELECT * FROM questions ";
            $stmt = $pdo->query($sql);
            $faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php
            foreach ($faqs as $faq) {
                // Affichage de chaque question
                echo '<article class="faq-item">';
                echo '<div class="question-header">';
                echo '<h3 class="question-title">' . htmlspecialchars($faq['intitule_Question']) . '</h3>';
                echo '<div class="question-meta">';
                echo '<span class="date">Posée le ' . htmlspecialchars($faq['date']) . '</span>';
                echo '<button class="toggle-btn">+</button>';
                echo '</div></div>';
                echo '<div class="answer-content">';
                
                // Affichage des réponses associées
                $sqlReplies = "SELECT * FROM reponses WHERE id_question = ?";
                $stmtReplies = $pdo->prepare($sqlReplies);
                $stmtReplies->execute([$faq['id_Question']]);
                $replies = $stmtReplies->fetchAll(PDO::FETCH_ASSOC);

                foreach ($replies as $reply) {
                    echo '<div class="answer">';
                    echo '<h4>Réponse officielle :</h4>';
                    echo '<p>' . htmlspecialchars($reply['contenu_reponse']) . '</p>';
                    echo '<div class="answer-meta">';
                    echo '<span>Réponse par <strong>' . htmlspecialchars($reply['auteur_reponse']) . '</strong></span>';
                    echo '<span>' . htmlspecialchars($reply['date_reponse']) . '</span>';
                    echo '</div></div>';
                }

                echo '<button class="reply-btn" data-question="' . $faq['id_Reponse'] . '">Répondre à cette question</button>';
                echo '</div></article>';
            }
            ?>

            <!-- Template d'une question, à cloner pour chaque question -->
            <article class="faq-item">
                <div class="question-header">
                    <h3 class="question-title">Comment créer un nouveau compte ?</h3>
                    <div class="question-meta">
                        <span class="date">Posée le 15 Nov 2024</span>
                        <button class="toggle-btn">+</button>
                    </div>
                </div>
                <div class="answer-content">
                    <div class="answer">
                        <h4>Réponse officielle :</h4>
                        <p>Pour créer un nouveau compte, cliquez sur le bouton "S'inscrire" en haut à droite de la page d'accueil. Remplissez le formulaire avec vos informations personnelles et validez votre adresse email via le lien qui vous sera envoyé.</p>
                        <div class="answer-meta">
                            <span>Réponse par <strong>Support Team</strong></span>
                            <span>16 Nov 2024</span>
                        </div>
                    </div>
                    <button class="reply-btn" data-question="1">Répondre à cette question</button>
                </div>
            </article>
        </section>
    </main>

    <!-- Modal pour poser une question (POST: title, content, email) -->
    <div id="askQuestionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Poser une nouvelle question</h2>
                <span class="close">&times;</span>
            </div>
            <form class="question-form" method="POST" action="add_question.php">
                <div class="form-group">
                    <label for="questionTitle">Titre de votre question *</label>
                    <input type="text" name="title" id="questionTitle" required placeholder="Résumez votre question en quelques mots">
                </div>

                <div class="form-group">
                    <label for="questionContent">Description détaillée *</label>
                    <textarea name="content" id="questionContent" required rows="5" placeholder="Décrivez votre problème ou question en détail..."></textarea>
                </div>

                <div class="form-group">
                    <label for="userEmail">Votre email (optionnel)</label>
                    <input type="email" name="email" id="userEmail" placeholder="Pour être notifié des réponses">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="cancelQuestion">Annuler</button>
                    <button type="submit" class="btn btn-primary">Publier la question</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal pour répondre à une question (POST: question_id, content, author, email) -->
    <div id="replyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Répondre à la question</h2>
                <span class="close">&times;</span>
            </div>
            <form class="reply-form" method="POST" action="add_reply.php">
                <input type="hidden" name="question_id" id="questionId" value="">

                <div class="form-group">
                    <label for="replyContent">Votre réponse *</label>
                    <textarea name="content" id="replyContent" required rows="5" placeholder="Partagez votre réponse ou solution..."></textarea>
                </div>

                <div class="form-group">
                    <label for="replyerName">Votre nom *</label>
                    <input type="text" name="author" id="replyerName" required placeholder="Comment souhaitez-vous apparaître ?">
                </div>

                <div class="form-group">
                    <label for="replyerEmail">Votre email (optionnel)</label>
                    <input type="email" name="email" id="replyerEmail" placeholder="Pour être contacté si besoin">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="cancelReply">Annuler</button>
                    <button type="submit" class="btn btn-primary">Publier la réponse</button>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>