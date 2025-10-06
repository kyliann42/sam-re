document.addEventListener('DOMContentLoaded', function() {
    // Éléments DOM
    const faqItems = document.querySelectorAll('.faq-item');
    const askQuestionBtn = document.getElementById('askQuestionBtn');
    const askQuestionModal = document.getElementById('askQuestionModal');
    const replyModal = document.getElementById('replyModal');
    const closeButtons = document.querySelectorAll('.close');
    const replyButtons = document.querySelectorAll('.reply-btn');

    // Toggle FAQ items
    faqItems.forEach(item => {
        const header = item.querySelector('.question-header');
        const toggleBtn = item.querySelector('.toggle-btn');
        
        header.addEventListener('click', () => {
            item.classList.toggle('active');
        });
    });



    // Modal pour poser une question
    askQuestionBtn.addEventListener('click', () => {
        askQuestionModal.style.display = 'block';
    });

    // Modal pour répondre
    replyButtons.forEach(button => {
        button.addEventListener('click', () => {
            const questionId = button.getAttribute('data-question');
            replyModal.style.display = 'block';
            document.getElementById('questionId').value = questionId;
        });
    });

    // Fermeture des modals
    closeButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.target.closest('.modal').style.display = 'none';
        });
    });

    // Fermeture modal en cliquant à l'extérieur
    window.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });

    // Boutons d'annulation
    document.getElementById('cancelQuestion').addEventListener('click', () => {
        askQuestionModal.style.display = 'none';
    });

    document.getElementById('cancelReply').addEventListener('click', () => {
        replyModal.style.display = 'none';
    });


});
