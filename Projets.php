<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets - Portfolio</title>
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

        /* Back Button */
        .back-btn {
            position: fixed;
            top: 100px;
            left: 2rem;
            z-index: 999;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: bold;
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        }

        /* Hero Section */
        .hero {
            height: 60vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-top: 80px;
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
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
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
            font-size: 1.3rem;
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

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 3rem 0;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 0.8rem 1.5rem;
            background: transparent;
            border: 2px solid rgba(139, 92, 246, 0.3);
            color: rgba(255, 255, 255, 0.8);
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .filter-tab:hover,
        .filter-tab.active {
            border-color: #8b5cf6;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(59, 130, 246, 0.2));
            color: #8b5cf6;
            transform: translateY(-2px);
        }

        /* Projects Grid */
        .projects-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .project-card {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(59, 130, 246, 0.1));
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 92, 246, 0.2);
            position: relative;
            cursor: pointer;
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .project-card:hover::before {
            left: 100%;
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.3);
            border-color: #8b5cf6;
        }

        .project-image {
            height: 200px;
            background: linear-gradient(45deg, #8b5cf6, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .project-content {
            padding: 1.5rem;
        }

        .project-title {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 0.8rem;
            color: #ffffff;
        }

        .project-description {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .project-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .tag {
            background: rgba(139, 92, 246, 0.3);
            color: #8b5cf6;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .project-links {
            display: flex;
            gap: 1rem;
        }

        .project-link {
            flex: 1;
            padding: 0.8rem 1rem;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        .link-demo {
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            color: white;
        }

        .link-code {
            background: transparent;
            color: #8b5cf6;
            border: 2px solid #8b5cf6;
        }

        .project-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 92, 246, 0.4);
        }

        /* Stats Section */
        .stats-section {
            background: rgba(139, 92, 246, 0.1);
            padding: 3rem 2rem;
            margin: 4rem 0;
            border-radius: 20px;
            text-align: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }

        /* Footer */
        .footer {
            background: #1a1a1a;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .back-btn {
                position: relative;
                top: auto;
                left: auto;
                margin: 2rem auto 1rem;
                display: flex;
                width: fit-content;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .filter-tabs {
                padding: 0 1rem;
            }

            .filter-tab {
                font-size: 0.9rem;
                padding: 0.6rem 1rem;
            }
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Particles */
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
                <li><a href="index.php">Accueil</a></li>
                <li><a href="#" class="active">Projets</a></li>
                <li><a href="carte_de_visite.html">Ma Carte</a></li>
                <li><a href="stage.php">Stages</a></li>
                <li><a href="apropos.html">À propos de moi</a></li>
            </ul>
        </div>
    </nav>

    <!-- Back Button -->
    <a href="index.php" class="back-btn">
        ← Retour à l'accueil
    </a>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Mes Projets</h1>
            <p class="subtitle">Une sélection de mes réalisations les plus remarquables</p>
        </div>
    </section>

    <!-- Filter Tabs -->
    <div class="projects-container">
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="all">Tous</button>
            <button class="filter-tab" data-filter="web">Web</button>
            <button class="filter-tab" data-filter="mobile">Mobile</button>
            <button class="filter-tab" data-filter="design">Design</button>
            <button class="filter-tab" data-filter="other">Autres</button>
        </div>

        <!-- Projects Grid -->
        <div class="projects-grid" id="projectsGrid">
            <!-- Projet 1 - Web -->
            <div class="project-card fade-in" data-category="web">
                <div class="project-image">🌐</div>
                <div class="project-content">
                    <h3 class="project-title">Site FAQ Moderne</h3>
                    <p class="project-description">
                        Application web FAQ, gestion des utilisateurs et intégration des questions et réponses en base de donnée .
                    </p>
                    <div class="project-tags">
                        <span class="tag">SQL</span>
                        <span class="tag">Base de Donnée</span>
                        <span class="tag">FAQ</span>
                    </div>
                    <div class="project-links">
                        <a href="projet.local\index.php" class="project-link link-demo">Voir le projet</a>
                        <a href="#" class="project-link link-code">Code source</a>
                    </div>
                </div>
            </div>

            <!-- Projet 2 - Mobile -->
            <div class="project-card fade-in" data-category="mobile">
                <div class="project-image">📱</div>
                <div class="project-content">
                    <h3 class="project-title">Carte Pizzeria</h3>
                    <p class="project-description">
                        Création simpliste d'une page web pour une pizzeria.
                    </p>
                    <div class="project-tags">
                        <span class="tag">HTML</span>
                        <span class="tag">CSS</span>
                        <span class="tag">Simple</span>
                    </div>
                    <div class="project-links">
                        <a href="menu.html" class="project-link link-demo">Voir le projet</a>
                        <a href="#" class="project-link link-code">Code source</a>
                    </div>
                </div>
            </div>

            <!-- Projet 3 - Design -->
            <div class="project-card fade-in" data-category="design">
                <div class="project-image">🎨</div>
                <div class="project-content">
                    <h3 class="project-title">Identité Visuelle Startup</h3>
                    <p class="project-description">
                        Création complète d'identité visuelle : logo, charte graphique, supports de communication et site web vitrine.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Adobe Creative</span>
                        <span class="tag">Figma</span>
                        <span class="tag">Branding</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link link-demo">Voir le projet</a>
                        <a href="#" class="project-link link-code">Behance</a>
                    </div>
                </div>
            </div>

            <!-- Projet 4 - Web -->
            <div class="project-card fade-in" data-category="web">
                <div class="project-image">⚡</div>
                <div class="project-content">
                    <h3 class="project-title">Dashboard Analytics</h3>
                    <p class="project-description">
                        Tableau de bord interactif pour l'analyse de données avec graphiques dynamiques et exportation de rapports.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Vue.js</span>
                        <span class="tag">D3.js</span>
                        <span class="tag">Laravel</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link link-demo">Voir le projet</a>
                        <a href="#" class="project-link link-code">Code source</a>
                    </div>
                </div>
            </div>

            <!-- Projet 5 - Other -->
            <div class="project-card fade-in" data-category="other">
                <div class="project-image">🤖</div>
                <div class="project-content">
                    <h3 class="project-title">Bot Discord Communautaire</h3>
                    <p class="project-description">
                        Bot Discord multifonctions avec système de modération, jeux, musique et commandes personnalisées pour serveurs.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Python</span>
                        <span class="tag">Discord.py</span>
                        <span class="tag">SQLite</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link link-demo">Voir le projet</a>
                        <a href="#" class="project-link link-code">Code source</a>
                    </div>
                </div>
            </div>

            <!-- Projet 6 - Mobile -->
            <div class="project-card fade-in" data-category="mobile">
                <div class="project-image">🏪</div>
                <div class="project-content">
                    <h3 class="project-title">App de Livraison Locale</h3>
                    <p class="project-description">
                        Application mobile connectant les commerces locaux aux clients avec géolocalisation et suivi des commandes en temps réel.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Flutter</span>
                        <span class="tag">Google Maps</span>
                        <span class="tag">Stripe</span>
                    </div>
                    <div class="project-links">
                        <a href="#" class="project-link link-demo">Voir le projet</a>
                        <a href="#" class="project-link link-code">Code source</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section fade-in">
            <h2 style="margin-bottom: 2rem; background: linear-gradient(135deg, #8b5cf6, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Statistiques</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" data-target="6">0</div>
                    <div class="stat-label">Projets Réalisés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="2">0</div>
                    <div class="stat-label">Clients Satisfaits</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="1">0</div>
                    <div class="stat-label">Années d'Expérience</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="100">0</div>
                    <div class="stat-label">% de Satisfaction</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Mon Portfolio. Tous droits réservés.</p>
    </footer>

    <script>
        // Particles creation
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;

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

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    // Animate stats numbers when visible
                    if (entry.target.classList.contains('stats-section')) {
                        animateStats();
                    }
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Filter functionality
        const filterTabs = document.querySelectorAll('.filter-tab');
        const projectCards = document.querySelectorAll('.project-card');

        filterTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                filterTabs.forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                tab.classList.add('active');

                const filterValue = tab.getAttribute('data-filter');
                
                // Filter projects
                projectCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    
                    if (filterValue === 'all' || cardCategory === filterValue) {
                        card.style.display = 'block';
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.style.opacity = '1';
                        }, 100);
                    } else {
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Animate statistics numbers
        function animateStats() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-target'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    stat.textContent = Math.floor(current);
                }, 16);
            });
        }

        // Navigation scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.nav-header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(26, 26, 26, 0.98)';
            } else {
                header.style.background = 'rgba(26, 26, 26, 0.95)';
            }
        });
    </script>
</body>
</html>