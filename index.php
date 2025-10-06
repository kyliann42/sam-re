<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio Professionnel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Navigation Header */
        .nav-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #8b5cf6;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: #ffffff;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border: 2px solid transparent;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-links a.active {
            border-color: #8b5cf6;
            color: #8b5cf6;
        }

        .nav-links a:hover {
            border-color: #8b5cf6;
            color: #8b5cf6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.1) 0%, transparent 50%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: slideInDown 1s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero .subtitle {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            animation: slideInUp 1s ease-out 0.3s both;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            animation: fadeInScale 1s ease-out 0.6s both;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            color: white;
        }

        .btn-secondary {
            background: transparent;
            color: #8b5cf6;
            border: 2px solid #8b5cf6;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:active::after {
            width: 300px;
            height: 300px;
        }

        /* Sections */
        .section {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            text-align: center;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Quick Links Section */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .link-card {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(59, 130, 246, 0.1));
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 92, 246, 0.2);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .link-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .link-card:hover::before {
            left: 100%;
        }

        .link-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.3);
            border-color: #8b5cf6;
        }

        .link-card-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .link-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #ffffff;
        }

        .link-card p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }

        /* About Preview */
        .about-preview {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 3rem;
            align-items: center;
            margin-top: 3rem;
        }

        .about-image {
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6rem;
            color: white;
            margin: 0 auto;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .about-text {
            font-size: 1.2rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.9);
        }

        /* Footer */
        .footer {
            background: #1a1a1a;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
        }

        .social-link {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                gap: 1rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero .subtitle {
                font-size: 1.2rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .quick-links {
                grid-template-columns: 1fr;
            }

            .about-preview {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .about-image {
                width: 200px;
                height: 200px;
                font-size: 4rem;
            }
        }

        /* Scroll animations */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        a {
            text-decoration: none;
        }

        /* Particles background */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #8b5cf6;
            border-radius: 50%;
            opacity: 0.3;
            animation: floatParticle 10s infinite linear;
        }

        @keyframes floatParticle {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 0.3;
            }

            90% {
                opacity: 0.3;
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Particles Background -->
    <div class="particles" id="particles"></div>

    <!-- Navigation -->
    <nav class="nav-header">
        <div class="nav-container">
            <div class="logo">Portfolio</div>
            <ul class="nav-links">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#projets">Projets</a></li>
                <li><a href="#carte">Ma Carte</a></li>
                <li><a href="#stage">Stages</a></li>
                <li><a href="#apropos">À propos de moi</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="accueil" class="hero">
        <div class="hero-content">
            <h1>Bienvenue sur mon Portfolio</h1>
            <p class="subtitle">Développeur créatif, Designer passionné & Traducteur</p>
            <div class="cta-buttons">
                <a href="#projets" class="btn btn-primary">Découvrir mes projets</a>
                <a href="carte_de_visite.html" class="btn btn-secondary">Me contacter</a>
            </div>
        </div>
    </section>

    <!-- PROJETS -->
    <section class="section fade-in">
        <h2>Navigation Rapide</h2>
        <div class="quick-links">
            <div class="link-card" onclick="scrollToSection('projets')">
                <div class="link-card-icon">🚀</div>
                <h3>Mes Projets</h3>
                <a href="Projets.php" class="btn btn-secondary">Un coup d'oeil ?</a>
            </div>

            <div class="link-card" onclick="scrollToSection('carte')">
                <div class="link-card-icon">🗺️</div>
                <h3>Ma Carte</h3>
                <p>Explorez ma localisation et mes zones d'intervention. Visualisez mon parcours professionnel de manière géographique.
                </p>

            </div>

            <div class="link-card" onclick="scrollToSection('contact')">
                <div class="link-card-icon">📧</div>
                <h3>Contact</h3>
                <p>Entrons en contact ! Discutons de vos projets, collaborations ou opportunités professionnelles.</p>
            </div>
        </div>
    </section>

    <!-- About Preview Section -->
    <section class="section fade-in">
        <h2>À Propos</h2>
        <div class="about-preview">
            <div class="about-image">👨‍💻</div>
            <div class="about-text">
                <p>Mon parcours est relativement inhabituelle. </p>
                <p>Mon parcours est quelque peu atypique.
                    Avant d'intégrer le BTS SIO, je suivais une formation en anglais (LLCER). Cependant, malgré un travail sérieux, mes résultats n’étaient pas à la hauteur de mes attentes. J’ai donc pris la décision de me réorienter complètement.
                    Ce choix m’a permis de me former dans le domaine de l’informatique, en particulier en programmation, tout en conservant un bon niveau en anglais.
                    Ayant déjà eu l’occasion de servir plusieurs fois de traducteur, je propose aujourd’hui mes services pour vous accompagner dans vos démarches administratives nécessitant une traduction français/anglais.</p>
                <br>
                <p>My academic path is somewhat unconventional.</p>
                <p>Before joining the BTS SIO program, I was studying English in a LLCER program. However, despite my serious efforts, my results did not meet my expectations, which led me to make a complete change in direction.
                    This decision allowed me to train in IT, with a particular focus on programming, while still maintaining strong English skills.
                    Having previously served as a translator on several occasions, I now offer my services to assist you with your administrative procedures that require French-English translation.</p>
            </div>
        </div>
    </section>

    <!-- Placeholder Sections -->
    <section id="projets" class="section fade-in" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div>
            <section class="section fade-in">
                <h2>Mes Projets</h2>
                <div class="quick-links">
                    <div class="link-card" onclick="scrollToSection('projets')">
                        <div class="link-card-icon">🚀</div>
                        <h3>Ici !</h3>
                        <a href="Projets.php" class="btn btn-secondary">Un apperçu de tout mes projets :</a>

                    </div>

                </div>
            </section>

            <section id="carte" class="section fade-in" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center;">
                <div>
                    <h2>Ma Carte</h2>
                    <img
                        src="region-occitanie-localisation.jpg">

                </div>
            </section>

            <section id="stage" class="section fade-in" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center;">
                <div>
                    <h2>Stages</h2>
                    <p style="font-size: 1.2rem; color: rgba(255,255,255,0.8);">Un résumé de mes stages :</p>
        <div class="quick-links">
            <div class="link-card" onclick="scrollToSection('projets')">
                <div class="link-card-icon">🚀</div>
                <h3>Mon expérience</h3>
                <a href="stage.php" class="btn btn-secondary">Voir</a>
            </div>
                </div>
                
            </section>

            <section id="apropos" class="section fade-in" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center;">
                <div>
                    <h2>À Propos de Moi</h2>
                    <p style="font-size: 1.2rem; color: rgba(255,255,255,0.8);">Actuellement étudiant en deuxième année de BTS SIO, je propose mes services pour la création de sites internet ainsi que pour la traduction de documents administratifs du français vers l’anglais (et inversement).
                        N'hésitez pas à me contacter via le lien suivant pour toute demande ou renseignement complémentaire :</p>
                    <a href="carte_de_visite.html" class="btn btn-link">Ma carte:</a>
                </div>
            </section>

            <!-- Footer -->
            <footer class="footer">
                <p>&copy; 2025 Mon Portfolio. Tous droits réservés.</p>
                <div class="social-links">
                    <a href="#" class="social-link">📧</a>
                    <a href="#" class="social-link">💼</a>
                    <a href="#" class="social-link">🐱</a>
                    <a href="#" class="social-link">🔗</a>
                </div>
            </footer>

            <script>
                // Scroll animations
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('.fade-in').forEach(el => {
                    observer.observe(el);
                });

                // Smooth scroll function
                function scrollToSection(sectionId) {
                    const element = document.getElementById(sectionId);
                    if (element) {
                        element.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }

                // Navigation scroll effect
                window.addEventListener('scroll', () => {
                    const header = document.querySelector('.nav-header');
                    if (window.scrollY > 100) {
                        header.style.background = 'rgba(26, 26, 26, 0.95)';
                    } else {
                        header.style.background = 'rgba(26, 26, 26, 0.9)';
                    }
                });

                // Create particles
                function createParticles() {
                    const particlesContainer = document.getElementById('particles');
                    const particleCount = 50;

                    for (let i = 0; i < particleCount; i++) {
                        const particle = document.createElement('div');
                        particle.className = 'particle';
                        particle.style.left = Math.random() * 100 + '%';
                        particle.style.animationDelay = Math.random() * 10 + 's';
                        particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                        particlesContainer.appendChild(particle);
                    }
                }

                // Initialize particles
                createParticles();

                // Smooth scroll for navigation links
                document.querySelectorAll('.nav-links a, .btn').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        const href = this.getAttribute('href');
                        if (href && href.startsWith('#')) {
                            e.preventDefault();
                            const targetId = href.substring(1);
                            scrollToSection(targetId);
                        }
                    });
                });
            </script>
</body>

</html>