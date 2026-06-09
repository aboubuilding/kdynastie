<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K DYSNATIE - Nos expertises</title>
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
            font-family: 'Kumbh Sans', sans-serif;
        }
        .rs-breadcrumb-menu li:last-child {
            color: #f5a623;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .rs-breadcrumb-title {
            font-size: 3rem;
            font-weight: 800;
            color: #004078;
            margin: 10px 0;
            font-family: 'Kumbh Sans', sans-serif;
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
            font-family: 'Kumbh Sans', sans-serif;
        }
        /* Expertises grid */
        .section-space {
            padding: 80px 0;
        }
        .expertises-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }
        .expertise-card {
            background: #fff;
            border-radius: 24px;
            padding: 35px 25px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #eef2f6;
        }
        .expertise-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,64,120,0.12);
            border-color: #f5a623;
        }
        .expertise-icon {
            background: #00407810;
            width: 90px;
            height: 90px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 30px;
            transition: 0.3s;
        }
        .expertise-icon i {
            font-size: 3rem;
            color: #004078;
        }
        .expertise-card:hover .expertise-icon {
            background: #004078;
        }
        .expertise-card:hover .expertise-icon i {
            color: white;
        }
        .expertise-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #004078;
            margin-bottom: 15px;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .expertise-line {
            width: 50px;
            height: 3px;
            background: #f5a623;
            margin: 15px auto;
        }
        .expertise-desc {
            color: #5b6e8c;
            font-size: 1.05rem;  /* Agrandi */
            margin-bottom: 20px;
            line-height: 1.5;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .expertise-btn a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #004078;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .expertise-btn a:hover {
            color: #f5a623;
            gap: 12px;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .expertises-grid {
                grid-template-columns: 1fr;
            }
            .rs-breadcrumb-title {
                font-size: 2rem;
            }
            .expertise-desc {
                font-size: 1rem;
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
                <li>Nos expertises</li>
            </ul>
        </div>
        <div class="rs-breadcrumb-title-wrapper">
            <h1 class="rs-breadcrumb-title">Nos expertises</h1>
            <div class="rs-breadcrumb-line"></div>
        </div>
        <p class="rs-breadcrumb-desc">Des compétences techniques pointues pour répondre à tous vos besoins en construction et génie civil.</p>
    </div>
</section>

<!-- Expertises grid -->
<section class="section-space">
    <div class="container">
        <div class="expertises-grid">
            <!-- Expertise 1 : Génie civil -->
            <div class="expertise-card">
                <div class="expertise-icon">
                    <i class="ri-road-map-line"></i>
                </div>
                <h3 class="expertise-title">Génie civil & VRD</h3>
                <div class="expertise-line"></div>
                <p class="expertise-desc">Conception et réalisation d’infrastructures lourdes : routes, ponts, ouvrages d’art, terrassements et réseaux divers.</p>
                <div class="expertise-btn">
                    <a href="#">En savoir plus <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
            <!-- Expertise 2 : Construction de routes -->
            <div class="expertise-card">
                <div class="expertise-icon">
                    <i class="ri-roadster-line"></i>
                </div>
                <h3 class="expertise-title">Construction de routes</h3>
                <div class="expertise-line"></div>
                <p class="expertise-desc">Routes bitumées, pistes rurales, éclairage public, signalisation et entretien d’infrastructures routières.</p>
                <div class="expertise-btn">
                    <a href="#">En savoir plus <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
            <!-- Expertise 3 : Bâtiments -->
            <div class="expertise-card">
                <div class="expertise-icon">
                    <i class="ri-building-line"></i>
                </div>
                <h3 class="expertise-title">Construction de bâtiments</h3>
                <div class="expertise-line"></div>
                <p class="expertise-desc">Bâtiments industriels, commerciaux, résidentiels, et ouvrages publics clé en main.</p>
                <div class="expertise-btn">
                    <a href="#">En savoir plus <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
            <!-- Expertise 4 : Assainissement -->
            <div class="expertise-card">
                <div class="expertise-icon">
                    <i class="ri-water-flash-line"></i>
                </div>
                <h3 class="expertise-title">Assainissement & hydraulique</h3>
                <div class="expertise-line"></div>
                <p class="expertise-desc">Réseaux d’eaux usées et pluviales, stations de pompage, bassins de rétention et traitement des eaux.</p>
                <div class="expertise-btn">
                    <a href="#">En savoir plus <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
            <!-- Expertise 5 : Promotion immobilière -->
            <div class="expertise-card">
                <div class="expertise-icon">
                    <i class="ri-home-4-line"></i>
                </div>
                <h3 class="expertise-title">Promotion immobilière</h3>
                <div class="expertise-line"></div>
                <p class="expertise-desc">Lotissements, villas, immeubles modernes, viabilisation de terrains et aménagement urbain.</p>
                <div class="expertise-btn">
                    <a href="#">En savoir plus <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
            <!-- Expertise 6 : Études & conseil -->
            <div class="expertise-card">
                <div class="expertise-icon">
                    <i class="ri-file-copy-line"></i>
                </div>
                <h3 class="expertise-title">Études & conseil technique</h3>
                <div class="expertise-line"></div>
                <p class="expertise-desc">Assistance à maîtrise d’ouvrage, études de sol, plans d’exécution, suivi de chantier et contrôle qualité.</p>
                <div class="expertise-btn">
                    <a href="#">En savoir plus <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>