<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K DYSNATIE - Projets en cours</title>
    <!-- Google Fonts - Kumbh Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- RemixIcon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Kumbh Sans', sans-serif;
            background: #ffffff;
            color: #1e293b;
            line-height: 1.5;
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        /* Breadcrumb */
        .rs-breadcrumb-area {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 60px 0;
            text-align: center;
        }
        .rs-breadcrumb-menu ul {
            display: flex;
            justify-content: center;
            gap: 10px;
            list-style: none;
            margin-bottom: 15px;
        }
        .rs-breadcrumb-menu a {
            color: #004078;
            text-decoration: none;
        }
        .rs-breadcrumb-menu li:last-child {
            color: #f5a623;
        }
        .rs-breadcrumb-title {
            font-size: 3rem;
            font-weight: 800;
            color: #004078;
            margin: 10px 0;
        }
        .rs-breadcrumb-line {
            width: 60px;
            height: 4px;
            background: #f5a623;
            display: inline-block;
            margin: 15px auto;
        }
        .rs-breadcrumb-desc {
            color: #5b6e8c;
            max-width: 600px;
            margin: 0 auto;
        }
        /* Projects grid */
        .section-space {
            padding: 80px 0;
        }
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        .project-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,64,120,0.12);
        }
        .project-thumb {
            position: relative;
            overflow: hidden;
            height: 220px;
        }
        .project-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }
        .project-card:hover .project-thumb img {
            transform: scale(1.05);
        }
        .project-content {
            padding: 25px;
        }
        .project-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .project-title a {
            color: #004078;
            text-decoration: none;
            transition: 0.2s;
        }
        .project-title a:hover {
            color: #f5a623;
        }
        .project-line {
            width: 50px;
            height: 3px;
            background: #f5a623;
            display: block;
            margin: 15px 0;
        }
        .project-desc {
            color: #5b6e8c;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        /* Progress bar */
        .progress-wrapper {
            margin: 15px 0;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: #004078;
        }
        .progress-bar-bg {
            background: #e2e8f0;
            border-radius: 20px;
            height: 8px;
            overflow: hidden;
        }
        .progress-fill {
            background: #004078;
            width: 0%;
            height: 100%;
            border-radius: 20px;
            transition: width 0.8s ease;
        }
        .project-card:hover .progress-fill {
            /* Animation déjà définie, mais on peut laisser */
        }
        .project-btn {
            margin-top: 20px;
        }
        .project-btn a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            color: #004078;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 0;
            transition: 0.2s;
        }
        .project-btn a:hover {
            color: #f5a623;
            gap: 12px;
        }
        /* Load more button */
        .load-more-wrapper {
            text-align: center;
            margin-top: 50px;
        }
        .load-more-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #004078;
            color: white;
            padding: 12px 32px;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }
        .load-more-btn:hover {
            background: #f5a623;
            transform: translateY(-3px);
        }
        /* Responsive */
        @media (max-width: 768px) {
            .projects-grid {
                grid-template-columns: 1fr;
            }
            .rs-breadcrumb-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- Breadcrumb -->
<section class="rs-breadcrumb-area">
    <div class="container">
        <div class="rs-breadcrumb-menu">
            <ul>
                <li><a href="#">Accueil</a></li>
                <li>Projets en cours</li>
            </ul>
        </div>
        <div class="rs-breadcrumb-title-wrapper">
            <h1 class="rs-breadcrumb-title">Projets en cours</h1>
            <div class="rs-breadcrumb-line"></div>
        </div>
        <p class="rs-breadcrumb-desc">Découvrez les chantiers que nous réalisons actuellement pour transformer les infrastructures du Togo et de l’Afrique.</p>
    </div>
</section>

<!-- Projets en cours grid -->
<section class="section-space">
    <div class="container">
        <div class="projects-grid">
            <!-- Projet 1 : Route Lomé-Kpalimé -->
            <div class="project-card">
                <div class="project-thumb">
                    <img src="https://images.pexels.com/photos/159306/construction-site-build-construction-159306.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Route Lomé-Kpalimé">
                </div>
                <div class="project-content">
                    <h3 class="project-title"><a href="#">Réhabilitation route Lomé – Kpalimé (50 km)</a></h3>
                    <span class="project-line"></span>
                    <p class="project-desc">Réfection de la chaussée, éclairage public, accotements et signalisation. Livraison prévue décembre 2025.</p>
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span>Avancement</span>
                            <span class="progress-percent">65%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-fill" style="width: 65%;"></div>
                        </div>
                    </div>
                    <div class="project-btn">
                        <a href="#">Suivre le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 2 : Marché de Dapaong -->
            <div class="project-card">
                <div class="project-thumb">
                    <img src="https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Marché de Dapaong">
                </div>
                <div class="project-content">
                    <h3 class="project-title"><a href="#">Construction du marché de Dapaong</a></h3>
                    <span class="project-line"></span>
                    <p class="project-desc">120 boutiques, hangars, parking et aires de livraison. Projet structurant pour les Savanes.</p>
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span>Avancement</span>
                            <span class="progress-percent">40%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-fill" style="width: 40%;"></div>
                        </div>
                    </div>
                    <div class="project-btn">
                        <a href="#">Suivre le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 3 : Pistes rurales – Plateaux -->
            <div class="project-card">
                <div class="project-thumb">
                    <img src="https://images.pexels.com/photos/279324/pexels-photo-279324.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Pistes rurales">
                </div>
                <div class="project-content">
                    <h3 class="project-title"><a href="#">Aménagement de pistes rurales – Plateaux</a></h3>
                    <span class="project-line"></span>
                    <p class="project-desc">85 km de pistes, 12 ponts busés, désenclavement de 25 villages.</p>
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span>Avancement</span>
                            <span class="progress-percent">80%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-fill" style="width: 80%;"></div>
                        </div>
                    </div>
                    <div class="project-btn">
                        <a href="#">Suivre le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 4 : Assainissement Tsévié -->
            <div class="project-card">
                <div class="project-thumb">
                    <img src="https://images.pexels.com/photos/2816137/pexels-photo-2816137.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Assainissement">
                </div>
                <div class="project-content">
                    <h3 class="project-title"><a href="#">Réseau d’assainissement – Tsévié</a></h3>
                    <span class="project-line"></span>
                    <p class="project-desc">15 km de caniveaux, station de pompage, bassin de rétention.</p>
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span>Avancement</span>
                            <span class="progress-percent">30%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-fill" style="width: 30%;"></div>
                        </div>
                    </div>
                    <div class="project-btn">
                        <a href="#">Suivre le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 5 : Siège préfecture de Kara -->
            <div class="project-card">
                <div class="project-thumb">
                    <img src="https://images.pexels.com/photos/280229/pexels-photo-280229.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Bâtiment administratif">
                </div>
                <div class="project-content">
                    <h3 class="project-title"><a href="#">Nouveau siège de la préfecture de Kara (R+2)</a></h3>
                    <span class="project-line"></span>
                    <p class="project-desc">Bureaux modernes, archives, salle de conférences. Respect des délais.</p>
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span>Avancement</span>
                            <span class="progress-percent">55%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-fill" style="width: 55%;"></div>
                        </div>
                    </div>
                    <div class="project-btn">
                        <a href="#">Suivre le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 6 : Lotissement "Cité verte" -->
            <div class="project-card">
                <div class="project-thumb">
                    <img src="https://images.pexels.com/photos/106399/pexels-photo-106399.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Lotissement">
                </div>
                <div class="project-content">
                    <h3 class="project-title"><a href="#">Lotissement « Cité verte » – Agoè (150 parcelles)</a></h3>
                    <span class="project-line"></span>
                    <p class="project-desc">Viabilisation eau, électricité, voirie, espaces verts.</p>
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span>Avancement</span>
                            <span class="progress-percent">25%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-fill" style="width: 25%;"></div>
                        </div>
                    </div>
                    <div class="project-btn">
                        <a href="#">Suivre le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="load-more-wrapper">
            <a href="#" class="load-more-btn">Voir plus de projets <i class="ri-arrow-down-line"></i></a>
        </div>
    </div>
</section>

<!-- Script optionnel pour animer les barres de progression au scroll -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des barres de progression lorsqu'elles entrent dans le viewport
        const progressBars = document.querySelectorAll('.progress-fill');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    const width = bar.style.width;
                    // Forcer une petite animation en réappliquant la largeur
                    bar.style.transition = 'width 0.8s ease';
                    // Déjà définie en inline, on peut la laisser
                    observer.unobserve(bar);
                }
            });
        }, { threshold: 0.2 });
        progressBars.forEach(bar => observer.observe(bar));
    });
</script>
</body>
</html>