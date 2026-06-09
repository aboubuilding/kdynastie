<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K DYSNATIE - Nos réalisations</title>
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
        /* Portfolio grid */
        .section-space {
            padding: 80px 0;
        }
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        .portfolio-item {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .portfolio-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,64,120,0.12);
        }
        .portfolio-thumb {
            position: relative;
            overflow: hidden;
            height: 250px;
        }
        .portfolio-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }
        .portfolio-item:hover .portfolio-thumb img {
            transform: scale(1.05);
        }
        .portfolio-content {
            padding: 25px;
        }
        .portfolio-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .portfolio-title a {
            color: #004078;
            text-decoration: none;
            transition: 0.2s;
        }
        .portfolio-title a:hover {
            color: #f5a623;
        }
        .portfolio-line {
            width: 50px;
            height: 3px;
            background: #f5a623;
            display: block;
            margin: 15px 0;
        }
        .portfolio-desc {
            color: #5b6e8c;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        .portfolio-btn a {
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
        .portfolio-btn a:hover {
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
            .portfolio-grid {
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
                <li>Nos réalisations</li>
            </ul>
        </div>
        <div class="rs-breadcrumb-title-wrapper">
            <h1 class="rs-breadcrumb-title">Nos réalisations</h1>
            <div class="rs-breadcrumb-line"></div>
        </div>
        <p class="rs-breadcrumb-desc">Découvrez une sélection de nos projets phares en construction, génie civil et infrastructures au Togo et en Afrique.</p>
    </div>
</section>

<!-- Portfolio grid -->
<section class="section-space">
    <div class="container">
        <div class="portfolio-grid">
            <!-- Projet 1 : Route Lomé-Kpalimé -->
            <div class="portfolio-item">
                <div class="portfolio-thumb">
                    <img src="https://images.pexels.com/photos/159306/construction-site-build-construction-159306.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Route Lomé-Kpalimé">
                </div>
                <div class="portfolio-content">
                    <h3 class="portfolio-title"><a href="#">Réhabilitation route Lomé – Kpalimé (50 km)</a></h3>
                    <span class="portfolio-line"></span>
                    <p class="portfolio-desc">Réfection complète de la chaussée, éclairage public, accotements et signalisation. Livrée en décembre 2025.</p>
                    <div class="portfolio-btn">
                        <a href="#">Voir le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 2 : Marché de Dapaong -->
            <div class="portfolio-item">
                <div class="portfolio-thumb">
                    <img src="https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Marché de Dapaong">
                </div>
                <div class="portfolio-content">
                    <h3 class="portfolio-title"><a href="#">Construction du marché de Dapaong</a></h3>
                    <span class="portfolio-line"></span>
                    <p class="portfolio-desc">120 boutiques, hangars, parking et aires de livraison. Un projet structurant pour la région des Savanes.</p>
                    <div class="portfolio-btn">
                        <a href="#">Voir le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 3 : Pistes rurales – Plateaux -->
            <div class="portfolio-item">
                <div class="portfolio-thumb">
                    <img src="https://images.pexels.com/photos/279324/pexels-photo-279324.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Pistes rurales">
                </div>
                <div class="portfolio-content">
                    <h3 class="portfolio-title"><a href="#">Aménagement de pistes rurales – Plateaux</a></h3>
                    <span class="portfolio-line"></span>
                    <p class="portfolio-desc">85 km de pistes, 12 ponts busés, désenclavement de 25 villages. Un projet d’envergure pour le développement local.</p>
                    <div class="portfolio-btn">
                        <a href="#">Voir le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 4 : Assainissement Tsévié -->
            <div class="portfolio-item">
                <div class="portfolio-thumb">
                    <img src="https://images.pexels.com/photos/2816137/pexels-photo-2816137.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Assainissement">
                </div>
                <div class="portfolio-content">
                    <h3 class="portfolio-title"><a href="#">Réseau d’assainissement – Tsévié</a></h3>
                    <span class="portfolio-line"></span>
                    <p class="portfolio-desc">15 km de caniveaux, station de pompage, bassin de rétention pour lutter contre les inondations.</p>
                    <div class="portfolio-btn">
                        <a href="#">Voir le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 5 : Siège préfecture de Kara -->
            <div class="portfolio-item">
                <div class="portfolio-thumb">
                    <img src="https://images.pexels.com/photos/280229/pexels-photo-280229.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Bâtiment administratif">
                </div>
                <div class="portfolio-content">
                    <h3 class="portfolio-title"><a href="#">Nouveau siège de la préfecture de Kara (R+2)</a></h3>
                    <span class="portfolio-line"></span>
                    <p class="portfolio-desc">Bâtiment moderne avec bureaux, archives, salle de conférences. Réalisé dans les délais.</p>
                    <div class="portfolio-btn">
                        <a href="#">Voir le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Projet 6 : Lotissement "Cité verte" -->
            <div class="portfolio-item">
                <div class="portfolio-thumb">
                    <img src="https://images.pexels.com/photos/106399/pexels-photo-106399.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Lotissement">
                </div>
                <div class="portfolio-content">
                    <h3 class="portfolio-title"><a href="#">Lotissement « Cité verte » – Agoè (150 parcelles)</a></h3>
                    <span class="portfolio-line"></span>
                    <p class="portfolio-desc">Viabilisation complète (eau, électricité, voirie, espaces verts). Un cadre de vie exceptionnel.</p>
                    <div class="portfolio-btn">
                        <a href="#">Voir le projet <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="load-more-wrapper">
            <a href="#" class="load-more-btn">Charger plus de réalisations <i class="ri-arrow-down-line"></i></a>
        </div>
    </div>
</section>

</body>
</html>