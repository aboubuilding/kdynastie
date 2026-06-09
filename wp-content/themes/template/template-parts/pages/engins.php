<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K DYSNATIE - Parc des engins</title>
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
        /* Engins grid */
        .section-space {
            padding: 80px 0;
        }
        .engins-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }
        .engin-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #eef2f6;
        }
        .engin-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,64,120,0.12);
            border-color: #f5a623;
        }
        .engin-thumb {
            height: 220px;
            overflow: hidden;
        }
        .engin-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }
        .engin-card:hover .engin-thumb img {
            transform: scale(1.05);
        }
        .engin-content {
            padding: 25px;
        }
        .engin-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #004078;
            margin-bottom: 10px;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .engin-line {
            width: 50px;
            height: 3px;
            background: #f5a623;
            margin: 15px 0;
        }
        .engin-desc {
            color: #5b6e8c;
            font-size: 0.95rem;
            margin-bottom: 15px;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .engin-specs {
            list-style: none;
            margin: 15px 0;
            padding: 0;
        }
        .engin-specs li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #1e293b;
            margin-bottom: 8px;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .engin-specs li i {
            color: #f5a623;
            font-size: 1rem;
        }
        .engin-btn a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #004078;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            font-family: 'Kumbh Sans', sans-serif;
        }
        .engin-btn a:hover {
            color: #f5a623;
            gap: 12px;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .engins-grid {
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
                <li>Parc des engins</li>
            </ul>
        </div>
        <div class="rs-breadcrumb-title-wrapper">
            <h1 class="rs-breadcrumb-title">Parc des engins</h1>
            <div class="rs-breadcrumb-line"></div>
        </div>
        <p class="rs-breadcrumb-desc">Une flotte moderne et performante pour mener à bien tous vos chantiers, dans les délais et en toute sécurité.</p>
    </div>
</section>

<!-- Engins grid -->
<section class="section-space">
    <div class="container">
        <div class="engins-grid">
            <!-- Engin 1 : Pelleteuse hydraulique -->
            <div class="engin-card">
                <div class="engin-thumb">
                    <img src="https://images.pexels.com/photos/133186/pexels-photo-133186.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Pelleteuse hydraulique">
                </div>
                <div class="engin-content">
                    <h3 class="engin-title">Pelleteuse hydraulique</h3>
                    <div class="engin-line"></div>
                    <p class="engin-desc">Engin polyvalent pour terrassement, excavation et démolition.</p>
                    <ul class="engin-specs">
                        <li><i class="ri-dashboard-line"></i> Poids : 25 tonnes</li>
                        <li><i class="ri-tools-line"></i> Godet : 1.2 m³</li>
                        <li><i class="ri-flashlight-line"></i> Moteur : 200 ch</li>
                    </ul>
                    <div class="engin-btn">
                        <a href="#">Demander un devis <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Engin 2 : Bulldozer -->
            <div class="engin-card">
                <div class="engin-thumb">
                    <img src="https://images.pexels.com/photos/1024998/pexels-photo-1024998.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Bulldozer">
                </div>
                <div class="engin-content">
                    <h3 class="engin-title">Bulldozer</h3>
                    <div class="engin-line"></div>
                    <p class="engin-desc">Pour les travaux de nivellement, déblaiement et poussage.</p>
                    <ul class="engin-specs">
                        <li><i class="ri-dashboard-line"></i> Poids : 32 tonnes</li>
                        <li><i class="ri-tools-line"></i> Lame : 4,5 m</li>
                        <li><i class="ri-flashlight-line"></i> Moteur : 350 ch</li>
                    </ul>
                    <div class="engin-btn">
                        <a href="#">Demander un devis <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Engin 3 : Chargeuse sur pneus -->
            <div class="engin-card">
                <div class="engin-thumb">
                    <img src="https://images.pexels.com/photos/119207/pexels-photo-119207.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Chargeuse">
                </div>
                <div class="engin-content">
                    <h3 class="engin-title">Chargeuse sur pneus</h3>
                    <div class="engin-line"></div>
                    <p class="engin-desc">Manutention, chargement de matériaux et travaux d’aménagement.</p>
                    <ul class="engin-specs">
                        <li><i class="ri-dashboard-line"></i> Capacité : 3.5 tonnes</li>
                        <li><i class="ri-tools-line"></i> Godet : 2.2 m³</li>
                        <li><i class="ri-flashlight-line"></i> Moteur : 180 ch</li>
                    </ul>
                    <div class="engin-btn">
                        <a href="#">Demander un devis <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Engin 4 : Tombereau -->
            <div class="engin-card">
                <div class="engin-thumb">
                    <img src="https://images.pexels.com/photos/2989286/pexels-photo-2989286.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Tombereau">
                </div>
                <div class="engin-content">
                    <h3 class="engin-title">Tombereau articulé</h3>
                    <div class="engin-line"></div>
                    <p class="engin-desc">Transport de matériaux sur chantier (terre, gravats, etc.).</p>
                    <ul class="engin-specs">
                        <li><i class="ri-dashboard-line"></i> Capacité : 25 tonnes</li>
                        <li><i class="ri-tools-line"></i> Volume : 15 m³</li>
                        <li><i class="ri-flashlight-line"></i> Moteur : 280 ch</li>
                    </ul>
                    <div class="engin-btn">
                        <a href="#">Demander un devis <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Engin 5 : Compacteur -->
            <div class="engin-card">
                <div class="engin-thumb">
                    <img src="https://images.pexels.com/photos/2344177/pexels-photo-2344177.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Compacteur">
                </div>
                <div class="engin-content">
                    <h3 class="engin-title">Compacteur vibrant</h3>
                    <div class="engin-line"></div>
                    <p class="engin-desc">Compactage des sols, couches de fondation et enrobés.</p>
                    <ul class="engin-specs">
                        <li><i class="ri-dashboard-line"></i> Poids : 12 tonnes</li>
                        <li><i class="ri-tools-line"></i> Largeur : 2,1 m</li>
                        <li><i class="ri-flashlight-line"></i> Moteur : 120 ch</li>
                    </ul>
                    <div class="engin-btn">
                        <a href="#">Demander un devis <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
            <!-- Engin 6 : Camion benne -->
            <div class="engin-card">
                <div class="engin-thumb">
                    <img src="https://images.pexels.com/photos/724464/pexels-photo-724464.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Camion benne">
                </div>
                <div class="engin-content">
                    <h3 class="engin-title">Camion benne</h3>
                    <div class="engin-line"></div>
                    <p class="engin-desc">Transport de matériaux hors chantier et approvisionnement.</p>
                    <ul class="engin-specs">
                        <li><i class="ri-dashboard-line"></i> Charge utile : 30 tonnes</li>
                        <li><i class="ri-tools-line"></i> Volume benne : 20 m³</li>
                        <li><i class="ri-flashlight-line"></i> Moteur : 400 ch</li>
                    </ul>
                    <div class="engin-btn">
                        <a href="#">Demander un devis <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>