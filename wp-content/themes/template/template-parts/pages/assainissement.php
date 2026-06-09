<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K DYSNATIE - Assainissement</title>
    <!-- Google Fonts - Kumbh Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- RemixIcon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* Force Kumbh Sans sur tous les éléments */
        * {
            font-family: 'Kumbh Sans', sans-serif !important;
        }
        body {
            background: #ffffff;
            color: #1e293b;
            line-height: 1.5;
        }
        /* Taille de base : 15px minimum */
        body, p, li, .step-desc, .benefit-desc, .section-desc, .rs-breadcrumb-desc,
        .step-title, .benefit-title, .btn-primary, .rs-breadcrumb-menu a,
        .rs-breadcrumb-menu li, .section-subtitle {
            font-size: 15px;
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
            max-width: 600px;
            margin: 0 auto;
        }
        /* General section */
        .section-space {
            padding: 80px 0;
        }
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: #004078;
            margin-bottom: 20px;
        }
        .section-subtitle {
            color: #f5a623;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 15px;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            align-items: center;
        }
        .col-text {
            flex: 1;
            min-width: 280px;
        }
        .col-image {
            flex: 1;
            min-width: 280px;
        }
        .col-image img {
            width: 100%;
            border-radius: 30px;
            box-shadow: 0 20px 35px rgba(0,64,120,0.1);
            transition: 0.3s;
        }
        .col-image img:hover {
            transform: scale(1.02);
        }
        .btn-primary {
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
            margin-top: 20px;
        }
        .btn-primary:hover {
            background: #f5a623;
            transform: translateY(-3px);
        }
        /* Benefits grid */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .benefit-card {
            background: #f8fafc;
            padding: 30px 20px;
            border-radius: 24px;
            text-align: center;
            transition: 0.3s;
        }
        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .benefit-icon {
            background: #00407810;
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
        }
        .benefit-icon i {
            font-size: 2rem;
            color: #004078;
        }
        .benefit-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        /* Steps */
        .steps-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
            margin-top: 40px;
        }
        .step-item {
            flex: 1;
            min-width: 200px;
            text-align: center;
        }
        .step-number {
            background: #004078;
            color: white;
            width: 50px;
            height: 50px;
            line-height: 50px;
            border-radius: 50%;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto 15px;
        }
        .step-title {
            font-weight: 700;
            margin-bottom: 8px;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .rs-breadcrumb-title {
                font-size: 2rem;
            }
            .section-title {
                font-size: 1.6rem;
            }
            .row {
                flex-direction: column;
            }
            .steps-wrapper {
                flex-direction: column;
            }
            body, p, li, .step-desc, .benefit-desc {
                font-size: 14px;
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
                <li><a href="#">Nos activités</a></li>
                <li>Assainissement</li>
            </ul>
        </div>
        <div class="rs-breadcrumb-title-wrapper">
            <h1 class="rs-breadcrumb-title">Assainissement</h1>
            <div class="rs-breadcrumb-line"></div>
        </div>
        <p class="rs-breadcrumb-desc">Des solutions durables pour la gestion des eaux usées et pluviales, au service des collectivités et des entreprises.</p>
    </div>
</section>

<!-- Présentation -->
<section class="section-space" style="padding-top: 0;">
    <div class="container">
        <div class="row">
            <div class="col-text">
                <span class="section-subtitle">Notre expertise</span>
                <h2 class="section-title">Assainissement : pour un environnement sain</h2>
                <p style="margin-bottom: 15px;">K DYSNATIE conçoit et réalise des réseaux d’assainissement performants, adaptés aux contextes urbains et ruraux. Nous intervenons sur l’ensemble de la chaîne : collecte, transport, traitement et rejet des eaux usées et pluviales.</p>
                <p>Nos ingénieurs maîtrisent les techniques modernes de drainage, de canalisations et de stations de pompage pour lutter contre les inondations et préserver la santé publique.</p>
                <a href="#" class="btn-primary">Demander un devis <i class="ri-arrow-right-line"></i></a>
            </div>
            <div class="col-image">
                <img src="https://images.pexels.com/photos/2816137/pexels-photo-2816137.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Assainissement K DYSNATIE">
            </div>
        </div>
    </div>
</section>

<!-- Avantages -->
<section style="background: #f8fafc; padding: 80px 0;">
    <div class="container">
        <div class="text-center" style="text-align: center; margin-bottom: 50px;">
            <span class="section-subtitle">Pourquoi nous choisir ?</span>
            <h2 class="section-title">Les atouts de nos solutions d’assainissement</h2>
            <div class="rs-breadcrumb-line" style="margin: 15px auto;"></div>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-water-flash-line"></i></div>
                <h3 class="benefit-title">Prévention des inondations</h3>
                <p class="benefit-desc">Réseaux de collecte des eaux pluviales dimensionnés pour évacuer efficacement les fortes précipitations.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-health-book-line"></i></div>
                <h3 class="benefit-title">Santé publique</h3>
                <p class="benefit-desc">Évacuation des eaux usées pour limiter les risques sanitaires et améliorer le cadre de vie.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-recycle-line"></i></div>
                <h3 class="benefit-title">Solutions durables</h3>
                <p class="benefit-desc">Matériaux résistants, techniques écologiques et maintenance simplifiée.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-bar-chart-2-line"></i></div>
                <h3 class="benefit-title">Conformité réglementaire</h3>
                <p class="benefit-desc">Respect des normes environnementales et rejets contrôlés.</p>
            </div>
        </div>
    </div>
</section>

<!-- Chiffres clés -->
<section style="padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-image">
                <img src="https://images.pexels.com/photos/158058/germany-railway-track-water-158058.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Projet assainissement">
            </div>
            <div class="col-text">
                <span class="section-subtitle">Réalisations</span>
                <h2 class="section-title">K DYSNATIE en chiffres</h2>
                <ul style="list-style: none; margin-top: 20px;">
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>+ de 150 km</strong> de canalisations posées</li>
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>12 stations</strong> de pompage et de traitement</li>
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>35 bassins</strong> de rétention construits</li>
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>98%</strong> de satisfaction client</li>
                </ul>
                <a href="#" class="btn-primary">Voir nos références <i class="ri-arrow-right-line"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Étapes de réalisation -->
<section style="background: #f8fafc; padding: 80px 0;">
    <div class="container">
        <div class="text-center" style="text-align: center; margin-bottom: 50px;">
            <span class="section-subtitle">Notre méthode</span>
            <h2 class="section-title">Comment nous réalisons vos projets</h2>
            <div class="rs-breadcrumb-line" style="margin: 15px auto;"></div>
        </div>
        <div class="steps-wrapper">
            <div class="step-item">
                <div class="step-number">1</div>
                <h4 class="step-title">Diagnostic & étude</h4>
                <p class="step-desc">Analyse des besoins, topographie, modélisation hydraulique.</p>
            </div>
            <div class="step-item">
                <div class="step-number">2</div>
                <h4 class="step-title">Conception</h4>
                <p class="step-desc">Dimensionnement des réseaux, choix des matériaux, plans détaillés.</p>
            </div>
            <div class="step-item">
                <div class="step-number">3</div>
                <h4 class="step-title">Travaux</h4>
                <p class="step-desc">Terrassement, pose de canalisations, raccordements, génie civil.</p>
            </div>
            <div class="step-item">
                <div class="step-number">4</div>
                <h4 class="step-title">Mise en service</h4>
                <p class="step-desc">Tests, formation des exploitants, suivi post-livraison.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA final -->
<section style="background: linear-gradient(135deg, #0a2540 0%, #01437d 100%); padding: 70px 0; text-align: center;">
    <div class="container">
        <h2 style="color: white; font-size: 1.8rem; font-weight: 800;">Vous avez un projet d’assainissement ?</h2>
        <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 20px auto;">Contactez nos experts pour une étude personnalisée et un devis sans engagement.</p>
        <a href="#" class="btn-primary" style="background: #f5a623; color: #0a2540;">Demander un devis <i class="ri-arrow-right-line"></i></a>
    </div>
</section>

</body>
</html>